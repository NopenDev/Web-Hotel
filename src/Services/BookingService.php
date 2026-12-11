<?php
declare(strict_types=1);

class BookingService
{
    public static function generateBookingCode(PDO $pdo): string
    {
        for ($i = 0; $i < 10; $i++) {
            $code = 'MZR-' . date('Ymd') . '-' . strtoupper(bin2hex(random_bytes(3)));
            $stmt = $pdo->prepare('SELECT id FROM reservations WHERE booking_code = :code LIMIT 1');
            $stmt->execute([':code' => $code]);
            if (!$stmt->fetch()) {
                return $code;
            }
        }
        return 'MZR-' . date('YmdHis') . '-' . random_int(100, 999);
    }

    public static function createReservation(
        PDO $pdo,
        int $userId,
        int $roomTypeId,
        string $checkIn,
        string $checkOut,
        int $guestCount,
        ?string $specialRequests = null
    ): array {
        $check = AvailabilityService::validateDatesAndGuests($checkIn, $checkOut, $guestCount);
        if (!$check['valid']) {
            return ['ok' => false, 'errors' => $check['errors']];
        }
        $nights = $check['nights'];
        $expiryMinutes = (int)app_config('pending_expiry_minutes', 30);

        try {
            $pdo->beginTransaction();

            // Read & lock room type inside transaction so price snapshot & capacity are atomic
            $rtStmt = $pdo->prepare("SELECT * FROM room_types WHERE id = :id AND status = 'active' LIMIT 1 FOR UPDATE");
            $rtStmt->execute([':id' => $roomTypeId]);
            $roomType = $rtStmt->fetch();
            if (!$roomType) {
                $pdo->rollBack();
                return ['ok' => false, 'errors' => ['Tipe kamar tidak ditemukan atau tidak aktif.']];
            }
            if ($guestCount > (int)$roomType['max_guests']) {
                $pdo->rollBack();
                return ['ok' => false, 'errors' => ['Jumlah tamu melebihi kapasitas maksimal tipe kamar (' . (int)$roomType['max_guests'] . ' tamu).']];
            }

            $pricePerNight = (float)$roomType['base_price'];
            $totalPrice = round($pricePerNight * $nights, 2);

            // Lazy expire stale pending reservations before checking availability
            AvailabilityService::expireStalePending($pdo);

            // Lock all active & operationally ready rooms for this room type
            $roomsStmt = $pdo->prepare(
                "SELECT id, room_number
                 FROM rooms
                 WHERE room_type_id = :rtid
                   AND status = 'active'
                   AND operational_status NOT IN ('maintenance', 'cleaning')
                 ORDER BY room_number ASC
                 FOR UPDATE"
            );
            $roomsStmt->execute([':rtid' => $roomTypeId]);
            $candidateRooms = $roomsStmt->fetchAll();

            if (empty($candidateRooms)) {
                $pdo->rollBack();
                return ['ok' => false, 'errors' => ['Belum ada unit kamar aktif dan siap huni untuk tipe kamar ini.']];
            }

            $allocatedRoom = null;
            $overlapStmt = $pdo->prepare(
                "SELECT id
                 FROM reservations
                 WHERE room_id = :room_id
                   AND check_in < :check_out
                   AND check_out > :check_in
                   AND (
                       status IN ('confirmed', 'checked_in')
                       OR (status = 'pending' AND (expires_at IS NULL OR expires_at >= NOW()))
                   )
                 LIMIT 1
                 FOR UPDATE"
            );

            foreach ($candidateRooms as $room) {
                $overlapStmt->execute([
                    ':room_id'   => (int)$room['id'],
                    ':check_in'  => $checkIn,
                    ':check_out' => $checkOut,
                ]);
                if (!$overlapStmt->fetch()) {
                    $allocatedRoom = $room;
                    break;
                }
            }

            if ($allocatedRoom === null) {
                $pdo->rollBack();
                return ['ok' => false, 'errors' => ['Maaf, seluruh unit untuk tipe kamar ini sudah terpesan pada rentang tanggal yang dipilih.']];
            }

            $bookingCode = self::generateBookingCode($pdo);
            $cleanReq = trim((string)$specialRequests);
            if (mb_strlen($cleanReq) > 1000) {
                $cleanReq = mb_substr($cleanReq, 0, 1000);
            }

            $ins = $pdo->prepare(
                "INSERT INTO reservations
                 (booking_code, user_id, room_id, check_in, check_out, guest_count, price_per_night, total_price, status, expires_at, special_requests)
                 VALUES
                 (:code, :uid, :rid, :ci, :co, :guests, :ppn, :total, 'pending', DATE_ADD(NOW(), INTERVAL :exp_mins MINUTE), :req)"
            );
            $ins->execute([
                ':code'     => $bookingCode,
                ':uid'      => $userId,
                ':rid'      => (int)$allocatedRoom['id'],
                ':ci'       => $checkIn,
                ':co'       => $checkOut,
                ':guests'   => $guestCount,
                ':ppn'      => $pricePerNight,
                ':total'    => $totalPrice,
                ':exp_mins' => $expiryMinutes,
                ':req'      => $cleanReq !== '' ? $cleanReq : null,
            ]);

            $reservationId = (int)$pdo->lastInsertId();
            $pdo->commit();

            return [
                'ok'             => true,
                'reservation_id' => $reservationId,
                'booking_code'   => $bookingCode,
                'room_number'    => $allocatedRoom['room_number'],
                'total_price'    => $totalPrice,
            ];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'errors' => ['Terjadi kesalahan saat memproses reservasi. Silakan coba lagi.']];
        }
    }

    public static function cancelByCustomer(PDO $pdo, int $reservationId, int $userId, string $reason): array
    {
        $cleanReason = trim($reason);
        if ($cleanReason === '') {
            $cleanReason = 'Dibatalkan oleh pelanggan.';
        }

        try {
            $pdo->beginTransaction();
            AvailabilityService::expireStalePending($pdo);

            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id AND user_id = :uid LIMIT 1 FOR UPDATE');
            $stmt->execute([':id' => $reservationId, ':uid' => $userId]);
            $res = $stmt->fetch();

            if (!$res) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Reservasi tidak ditemukan.'];
            }
            if ($res['status'] !== 'pending') {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Hanya reservasi berstatus Menunggu Konfirmasi (pending) yang dapat dibatalkan langsung oleh pelanggan.'];
            }

            $upd = $pdo->prepare(
                "UPDATE reservations
                 SET status = 'cancelled', cancellation_reason = :reason
                 WHERE id = :id AND user_id = :uid AND status = 'pending'"
            );
            $upd->execute([
                ':reason' => mb_substr($cleanReason, 0, 500),
                ':id'     => $reservationId,
                ':uid'    => $userId,
            ]);

            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Reservasi tidak dapat dibatalkan karena statusnya sudah berubah.'];
            }

            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Terjadi kesalahan saat membatalkan reservasi.'];
        }
    }

    public static function transitionByAdmin(PDO $pdo, int $reservationId, string $targetStatus, ?string $reason = null, ?int $actorId = null): array
    {
        $cleanReason = $reason !== null ? mb_substr(trim($reason), 0, 500) : null;
        if (in_array($targetStatus, ['rejected', 'cancelled'], true) && ($cleanReason === null || $cleanReason === '')) {
            return ['ok' => false, 'error' => 'Alasan penolakan atau pembatalan wajib diisi.'];
        }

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

            $current = (string)$res['status'];
            $allowed = [
                'pending'    => ['confirmed', 'rejected', 'cancelled'],
                'confirmed'  => ['checked_in', 'cancelled'],
                'checked_in' => ['checked_out'],
            ];

            if (!isset($allowed[$current]) || !in_array($targetStatus, $allowed[$current], true)) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => "Transisi status dari '{$current}' ke '{$targetStatus}' tidak diizinkan."];
            }

            if ($targetStatus === 'confirmed' && $res['expires_at'] && strtotime((string)$res['expires_at']) < time()) {
                $pdo->prepare("UPDATE reservations SET status = 'expired' WHERE id = :id AND status = 'pending'")->execute([':id' => $reservationId]);
                $pdo->commit();
                return ['ok' => false, 'error' => 'Reservasi sudah melewati batas waktu kedaluwarsa dan otomatis menjadi expired.'];
            }

            $upd = $pdo->prepare(
                'UPDATE reservations
                 SET status = :target,
                     cancellation_reason = COALESCE(:reason, cancellation_reason)
                 WHERE id = :id AND status = :current'
            );
            $upd->execute([
                ':target'  => $targetStatus,
                ':reason'  => $cleanReason !== '' ? $cleanReason : null,
                ':id'      => $reservationId,
                ':current' => $current,
            ]);

            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Status reservasi telah berubah oleh proses lain. Muat ulang halaman.'];
            }

            // Synchronize room operational_status identically to WorkerService
            if ($targetStatus === 'checked_in') {
                $pdo->prepare("UPDATE rooms SET operational_status = 'occupied' WHERE id = :rid")
                    ->execute([':rid' => (int)$res['room_id']]);
            } elseif ($targetStatus === 'checked_out') {
                $pdo->prepare("UPDATE rooms SET operational_status = 'cleaning' WHERE id = :rid")
                    ->execute([':rid' => (int)$res['room_id']]);
            }

            if ($actorId !== null && class_exists('WorkerService')) {
                WorkerService::logActivity(
                    $pdo,
                    $actorId,
                    'admin_status_' . $targetStatus,
                    'reservation',
                    $reservationId,
                    "Admin mengubah status booking {$res['booking_code']} (Kamar {$res['room_number']}) dari {$current} ke {$targetStatus}."
                );
            }

            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal memperbarui status reservasi.'];
        }
    }
}
