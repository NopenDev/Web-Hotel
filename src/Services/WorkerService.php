<?php
declare(strict_types=1);

class WorkerService
{
    public static function logActivity(PDO $pdo, int $userId, string $actionType, string $targetType, int $targetId, string $description): void
    {
        $ins = $pdo->prepare(
            'INSERT INTO worker_activity_logs (user_id, action_type, target_type, target_id, description)
             VALUES (:uid, :act, :tt, :tid, :desc)'
        );
        $ins->execute([
            ':uid'  => $userId,
            ':act'  => mb_substr($actionType, 0, 60),
            ':tt'   => mb_substr($targetType, 0, 40),
            ':tid'  => $targetId,
            ':desc' => mb_substr($description, 0, 500),
        ]);
    }

    public static function getDashboardData(PDO $pdo): array
    {
        AvailabilityService::expireStalePending($pdo);

        $arrivalsCount = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'confirmed'")->fetchColumn();
        $departuresCount = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE status = 'checked_in'")->fetchColumn();
        $cleaningRooms = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE operational_status = 'cleaning'")->fetchColumn();
        $openIssues = (int)$pdo->query("SELECT COUNT(*) FROM room_issue_reports WHERE status IN ('open','in_progress')")->fetchColumn();

        $opCounts = [];
        foreach ($pdo->query('SELECT operational_status, COUNT(*) AS cnt FROM rooms GROUP BY operational_status')->fetchAll() as $r) {
            $opCounts[$r['operational_status']] = (int)$r['cnt'];
        }

        $todayArrivals = $pdo->query(
            "SELECT r.*, u.full_name AS customer_name, u.phone AS customer_phone,
                    rm.room_number, rt.name AS room_type_name,
                    (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
             FROM reservations r
             JOIN users u ON u.id = r.user_id
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.status = 'confirmed'
             ORDER BY r.check_in ASC, r.id ASC
             LIMIT 10"
        )->fetchAll();

        $activeStays = $pdo->query(
            "SELECT r.*, u.full_name AS customer_name, rm.room_number, rt.name AS room_type_name
             FROM reservations r
             JOIN users u ON u.id = r.user_id
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.status = 'checked_in'
             ORDER BY r.check_out ASC, r.id ASC
             LIMIT 10"
        )->fetchAll();

        $recentLogs = $pdo->query(
            'SELECT l.*, u.full_name AS actor_name
             FROM worker_activity_logs l
             JOIN users u ON u.id = l.user_id
             ORDER BY l.created_at DESC
             LIMIT 8'
        )->fetchAll();

        return [
            'arrivals_count'   => $arrivalsCount,
            'departures_count' => $departuresCount,
            'cleaning_rooms'   => $cleaningRooms,
            'open_issues'      => $openIssues,
            'op_counts'        => $opCounts,
            'today_arrivals'   => $todayArrivals,
            'active_stays'     => $activeStays,
            'recent_logs'      => $recentLogs,
        ];
    }

    public static function processCheckIn(PDO $pdo, int $reservationId, int $workerId): array
    {
        try {
            $pdo->beginTransaction();
            AvailabilityService::expireStalePending($pdo);

            $stmt = $pdo->prepare(
                'SELECT r.*, rm.room_number
                 FROM reservations r
                 JOIN rooms rm ON rm.id = r.room_id
                 WHERE r.id = :id LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([':id' => $reservationId]);
            $res = $stmt->fetch();

            if (!$res) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Reservasi tidak ditemukan.'];
            }
            if ($res['status'] !== 'confirmed') {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Hanya reservasi berstatus Dikonfirmasi (confirmed) yang dapat diproses Check-In.'];
            }

            $upd = $pdo->prepare("UPDATE reservations SET status = 'checked_in' WHERE id = :id AND status = 'confirmed'");
            $upd->execute([':id' => $reservationId]);
            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Check-In batal karena status reservasi telah berubah.'];
            }

            $pdo->prepare("UPDATE rooms SET operational_status = 'occupied' WHERE id = :rid")
                ->execute([':rid' => (int)$res['room_id']]);

            self::logActivity(
                $pdo,
                $workerId,
                'check_in',
                'reservation',
                $reservationId,
                "Check-In diproses untuk booking {$res['booking_code']} (Kamar {$res['room_number']}). Status operasional kamar -> occupied."
            );
            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal memproses Check-In.'];
        }
    }

    public static function processCheckOut(PDO $pdo, int $reservationId, int $workerId): array
    {
        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare(
                'SELECT r.*, rm.room_number
                 FROM reservations r
                 JOIN rooms rm ON rm.id = r.room_id
                 WHERE r.id = :id LIMIT 1 FOR UPDATE'
            );
            $stmt->execute([':id' => $reservationId]);
            $res = $stmt->fetch();

            if (!$res) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Reservasi tidak ditemukan.'];
            }
            if ($res['status'] !== 'checked_in') {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Hanya reservasi berstatus Check-In yang dapat diproses Check-Out.'];
            }

            $upd = $pdo->prepare("UPDATE reservations SET status = 'checked_out' WHERE id = :id AND status = 'checked_in'");
            $upd->execute([':id' => $reservationId]);
            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Check-Out batal karena status reservasi telah berubah.'];
            }

            $pdo->prepare("UPDATE rooms SET operational_status = 'cleaning' WHERE id = :rid")
                ->execute([':rid' => (int)$res['room_id']]);

            self::logActivity(
                $pdo,
                $workerId,
                'check_out',
                'reservation',
                $reservationId,
                "Check-Out diproses untuk booking {$res['booking_code']} (Kamar {$res['room_number']}). Status operasional kamar -> cleaning."
            );
            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal memproses Check-Out.'];
        }
    }

    public static function updateRoomOperationalStatus(PDO $pdo, int $roomId, string $opStatus, int $workerId, ?string $note = null): array
    {
        $allowed = ['available', 'occupied', 'cleaning', 'maintenance', 'reserved'];
        if (!in_array($opStatus, $allowed, true)) {
            return ['ok' => false, 'error' => 'Status operasional kamar tidak valid.'];
        }

        try {
            $pdo->beginTransaction();

            $st = $pdo->prepare('SELECT id, room_number, operational_status FROM rooms WHERE id = :id LIMIT 1 FOR UPDATE');
            $st->execute([':id' => $roomId]);
            $room = $st->fetch();
            if (!$room) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Unit kamar tidak ditemukan.'];
            }

            // Guard: cannot mark a room as available/cleaning/reserved while a guest is actively checked_in
            if ($opStatus !== 'occupied') {
                $activeStay = $pdo->prepare("SELECT booking_code FROM reservations WHERE room_id = :rid AND status = 'checked_in' LIMIT 1 FOR UPDATE");
                $activeStay->execute([':rid' => $roomId]);
                $stay = $activeStay->fetch();
                if ($stay) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => "Kamar {$room['room_number']} sedang ditempati tamu ({$stay['booking_code']}). Proses Check-Out terlebih dahulu."];
                }
            }

            $upd = $pdo->prepare('UPDATE rooms SET operational_status = :op WHERE id = :id');
            $upd->execute([':op' => $opStatus, ':id' => $roomId]);

            $desc = "Status operasional Kamar {$room['room_number']} diubah dari {$room['operational_status']} menjadi {$opStatus}.";
            if ($note !== null && trim($note) !== '') {
                $desc .= ' Catatan: ' . trim($note);
            }
            self::logActivity($pdo, $workerId, 'room_status_update', 'room', $roomId, $desc);

            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal memperbarui status operasional kamar.'];
        }
    }

    public static function createIssueReport(PDO $pdo, int $roomId, int $workerId, string $issueType, string $description): array
    {
        if (!in_array($issueType, ['cleaning', 'damage', 'inspection'], true)) {
            return ['ok' => false, 'error' => 'Jenis laporan tidak valid.'];
        }
        $cleanDesc = trim($description);
        if (mb_strlen($cleanDesc) < 5) {
            return ['ok' => false, 'error' => 'Deskripsi laporan minimal 5 karakter.'];
        }

        $st = $pdo->prepare('SELECT id, room_number FROM rooms WHERE id = :id LIMIT 1');
        $st->execute([':id' => $roomId]);
        $room = $st->fetch();
        if (!$room) {
            return ['ok' => false, 'error' => 'Unit kamar tidak ditemukan.'];
        }

        $ins = $pdo->prepare(
            "INSERT INTO room_issue_reports (room_id, reported_by, issue_type, description, status)
             VALUES (:rid, :uid, :type, :desc, 'open')"
        );
        $ins->execute([
            ':rid'  => $roomId,
            ':uid'  => $workerId,
            ':type' => $issueType,
            ':desc' => mb_substr($cleanDesc, 0, 500),
        ]);
        $issueId = (int)$pdo->lastInsertId();

        if ($issueType === 'damage') {
            $pdo->prepare("UPDATE rooms SET operational_status = 'maintenance' WHERE id = :id")->execute([':id' => $roomId]);
        } elseif ($issueType === 'cleaning') {
            $pdo->prepare("UPDATE rooms SET operational_status = 'cleaning' WHERE id = :id")->execute([':id' => $roomId]);
        }

        self::logActivity(
            $pdo,
            $workerId,
            'issue_report',
            'issue',
            $issueId,
            "Laporan ({$issueType}) untuk Kamar {$room['room_number']}: " . mb_substr($cleanDesc, 0, 300)
        );

        return ['ok' => true, 'issue_id' => $issueId];
    }

    public static function updateIssueStatusByAdmin(PDO $pdo, int $issueId, int $adminId, string $status, ?string $adminNote = null): array
    {
        if (!in_array($status, ['open', 'in_progress', 'resolved'], true)) {
            return ['ok' => false, 'error' => 'Status penanganan tidak valid.'];
        }

        $st = $pdo->prepare('SELECT * FROM room_issue_reports WHERE id = :id LIMIT 1');
        $st->execute([':id' => $issueId]);
        $issue = $st->fetch();
        if (!$issue) {
            return ['ok' => false, 'error' => 'Laporan tidak ditemukan.'];
        }

        $resolvedAt = $status === 'resolved' ? date('Y-m-d H:i:s') : null;
        $upd = $pdo->prepare(
            'UPDATE room_issue_reports
             SET status = :st, admin_note = :note, resolved_by = :aid, resolved_at = :rat
             WHERE id = :id'
        );
        $upd->execute([
            ':st'   => $status,
            ':note' => trim((string)$adminNote) !== '' ? mb_substr(trim((string)$adminNote), 0, 500) : $issue['admin_note'],
            ':aid'  => $adminId,
            ':rat'  => $resolvedAt,
            ':id'   => $issueId,
        ]);

        self::logActivity(
            $pdo,
            $adminId,
            'issue_resolved',
            'issue',
            $issueId,
            "Admin memperbarui status laporan masalah #{$issueId} menjadi {$status}."
        );

        return ['ok' => true];
    }
}
