<?php
declare(strict_types=1);

class PaymentService
{
    public static function createAttempt(
        PDO $pdo,
        int $reservationId,
        int $userId,
        string $method,
        ?string $referenceCode = null,
        ?string $customerNote = null
    ): array {
        AvailabilityService::expireStalePending($pdo);

        if (!in_array($method, ['cash_at_hotel', 'bank_transfer_simulated'], true)) {
            return ['ok' => false, 'error' => 'Metode pembayaran simulasi tidak valid.'];
        }

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id AND user_id = :uid LIMIT 1');
        $stmt->execute([':id' => $reservationId, ':uid' => $userId]);
        $res = $stmt->fetch();

        if (!$res) {
            return ['ok' => false, 'error' => 'Reservasi tidak ditemukan atau bukan milik Anda.'];
        }

        if (!in_array($res['status'], ['pending', 'confirmed'], true)) {
            return ['ok' => false, 'error' => 'Pembayaran hanya dapat dibuat untuk reservasi berstatus Menunggu Konfirmasi atau Dikonfirmasi.'];
        }

        // Check if already paid
        $paidCheck = $pdo->prepare("SELECT id FROM payments WHERE reservation_id = :rid AND payment_status = 'paid' LIMIT 1");
        $paidCheck->execute([':rid' => $reservationId]);
        if ($paidCheck->fetch()) {
            return ['ok' => false, 'error' => 'Reservasi ini sudah memiliki pembayaran terverifikasi (Lunas).'];
        }

        $ref = trim((string)$referenceCode);
        if ($ref === '') {
            $prefix = $method === 'bank_transfer_simulated' ? 'SIM-TRF-' : 'SIM-CSH-';
            $ref = $prefix . date('YmdHis') . '-' . strtoupper(bin2hex(random_bytes(2)));
        } else {
            $ref = mb_substr($ref, 0, 100);
            $dup = $pdo->prepare('SELECT id FROM payments WHERE reference_code = :ref LIMIT 1');
            $dup->execute([':ref' => $ref]);
            if ($dup->fetch()) {
                return ['ok' => false, 'error' => 'Kode referensi simulasi sudah pernah digunakan. Gunakan kode lain.'];
            }
        }

        $status = ($method === 'bank_transfer_simulated') ? 'pending_verification' : 'pending_verification';
        $note = trim((string)$customerNote);

        // Server always computes amount from reservation.total_price
        $ins = $pdo->prepare(
            "INSERT INTO payments (reservation_id, payment_method, amount, payment_status, reference_code, customer_note)
             VALUES (:rid, :method, :amount, :status, :ref, :note)"
        );
        $ins->execute([
            ':rid'    => $reservationId,
            ':method' => $method,
            ':amount' => (float)$res['total_price'],
            ':status' => $status,
            ':ref'    => $ref,
            ':note'   => $note !== '' ? mb_substr($note, 0, 500) : null,
        ]);

        return [
            'ok'             => true,
            'payment_id'     => (int)$pdo->lastInsertId(),
            'reference_code' => $ref,
        ];
    }

    public static function processVerification(
        PDO $pdo,
        int $paymentId,
        int $adminId,
        string $action,
        ?string $adminNote = null
    ): array {
        $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id LIMIT 1');
        $stmt->execute([':id' => $paymentId]);
        $pay = $stmt->fetch();

        if (!$pay) {
            return ['ok' => false, 'error' => 'Data pembayaran tidak ditemukan.'];
        }

        $note = trim((string)$adminNote);
        if ($action === 'approve') {
            if (!in_array($pay['payment_status'], ['unpaid', 'pending_verification'], true)) {
                return ['ok' => false, 'error' => 'Pembayaran ini tidak dalam status yang dapat diverifikasi.'];
            }
            $upd = $pdo->prepare(
                "UPDATE payments
                 SET payment_status = 'paid', admin_note = :note, verified_by = :aid, verified_at = NOW()
                 WHERE id = :id"
            );
            $upd->execute([
                ':note' => $note !== '' ? mb_substr($note, 0, 500) : 'Pembayaran simulasi diverifikasi oleh admin.',
                ':aid'  => $adminId,
                ':id'   => $paymentId,
            ]);
            return ['ok' => true];
        }

        if ($action === 'reject') {
            if (!in_array($pay['payment_status'], ['unpaid', 'pending_verification'], true)) {
                return ['ok' => false, 'error' => 'Pembayaran ini tidak dalam status yang dapat ditolak.'];
            }
            if ($note === '') {
                return ['ok' => false, 'error' => 'Alasan penolakan pembayaran wajib diisi.'];
            }
            $upd = $pdo->prepare(
                "UPDATE payments
                 SET payment_status = 'rejected', admin_note = :note, verified_by = :aid, verified_at = NOW()
                 WHERE id = :id"
            );
            $upd->execute([
                ':note' => mb_substr($note, 0, 500),
                ':aid'  => $adminId,
                ':id'   => $paymentId,
            ]);
            return ['ok' => true];
        }

        if ($action === 'refund') {
            if ($pay['payment_status'] !== 'paid') {
                return ['ok' => false, 'error' => 'Hanya pembayaran berstatus Lunas yang dapat ditandai Refunded.'];
            }
            if ($note === '') {
                return ['ok' => false, 'error' => 'Catatan pengembalian dana wajib diisi.'];
            }
            $upd = $pdo->prepare(
                "UPDATE payments
                 SET payment_status = 'refunded', admin_note = :note, verified_by = :aid, verified_at = NOW()
                 WHERE id = :id"
            );
            $upd->execute([
                ':note' => mb_substr($note, 0, 500),
                ':aid'  => $adminId,
                ':id'   => $paymentId,
            ]);
            return ['ok' => true];
        }

        return ['ok' => false, 'error' => 'Aksi verifikasi tidak dikenal.'];
    }
}
