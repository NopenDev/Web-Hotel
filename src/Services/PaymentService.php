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
        if (!in_array($method, ['cash_at_hotel', 'bank_transfer_simulated'], true)) {
            return ['ok' => false, 'error' => 'Metode pembayaran simulasi tidak valid.'];
        }

        try {
            $pdo->beginTransaction();
            AvailabilityService::expireStalePending($pdo);

            // Lock parent reservation row to make paid check + insert atomic
            $stmt = $pdo->prepare('SELECT * FROM reservations WHERE id = :id AND user_id = :uid LIMIT 1 FOR UPDATE');
            $stmt->execute([':id' => $reservationId, ':uid' => $userId]);
            $res = $stmt->fetch();

            if (!$res) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Reservasi tidak ditemukan atau bukan milik Anda.'];
            }

            if (!in_array($res['status'], ['pending', 'confirmed'], true)) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Pembayaran hanya dapat dibuat untuk reservasi berstatus Menunggu Konfirmasi atau Dikonfirmasi.'];
            }

            // Atomic check inside reservation lock
            $paidCheck = $pdo->prepare("SELECT id FROM payments WHERE reservation_id = :rid AND payment_status = 'paid' LIMIT 1 FOR UPDATE");
            $paidCheck->execute([':rid' => $reservationId]);
            if ($paidCheck->fetch()) {
                $pdo->rollBack();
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
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Kode referensi simulasi sudah pernah digunakan. Gunakan kode lain.'];
                }
            }

            $note = trim((string)$customerNote);

            // Server always computes amount from reservation.total_price
            $ins = $pdo->prepare(
                "INSERT INTO payments (reservation_id, payment_method, amount, payment_status, reference_code, customer_note)
                 VALUES (:rid, :method, :amount, 'pending_verification', :ref, :note)"
            );
            $ins->execute([
                ':rid'    => $reservationId,
                ':method' => $method,
                ':amount' => (float)$res['total_price'],
                ':ref'    => $ref,
                ':note'   => $note !== '' ? mb_substr($note, 0, 500) : null,
            ]);

            $paymentId = (int)$pdo->lastInsertId();
            $pdo->commit();

            return [
                'ok'             => true,
                'payment_id'     => $paymentId,
                'reference_code' => $ref,
            ];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal menyimpan percobaan pembayaran. Silakan coba lagi.'];
        }
    }

    public static function processVerification(
        PDO $pdo,
        int $paymentId,
        int $adminId,
        string $action,
        ?string $adminNote = null
    ): array {
        if (!in_array($action, ['approve', 'reject', 'refund'], true)) {
            return ['ok' => false, 'error' => 'Aksi verifikasi tidak dikenal.'];
        }

        $note = trim((string)$adminNote);
        if (in_array($action, ['reject', 'refund'], true) && $note === '') {
            return ['ok' => false, 'error' => $action === 'reject' ? 'Alasan penolakan pembayaran wajib diisi.' : 'Catatan pengembalian dana wajib diisi.'];
        }

        try {
            $pdo->beginTransaction();

            $stmt = $pdo->prepare('SELECT * FROM payments WHERE id = :id LIMIT 1 FOR UPDATE');
            $stmt->execute([':id' => $paymentId]);
            $pay = $stmt->fetch();

            if (!$pay) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Data pembayaran tidak ditemukan.'];
            }

            // Lock parent reservation row to serialize all verifications for the same reservation
            $pdo->prepare('SELECT id FROM reservations WHERE id = :rid LIMIT 1 FOR UPDATE')
                ->execute([':rid' => (int)$pay['reservation_id']]);

            if ($action === 'approve') {
                if (!in_array($pay['payment_status'], ['unpaid', 'pending_verification'], true)) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Pembayaran ini tidak dalam status yang dapat diverifikasi.'];
                }

                // Prevent double-paid approval when multiple attempts were submitted earlier
                $alreadyPaid = $pdo->prepare(
                    "SELECT id FROM payments WHERE reservation_id = :rid AND payment_status = 'paid' AND id <> :pid LIMIT 1 FOR UPDATE"
                );
                $alreadyPaid->execute([':rid' => (int)$pay['reservation_id'], ':pid' => $paymentId]);
                if ($alreadyPaid->fetch()) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Reservasi ini sudah memiliki pembayaran lain yang berstatus Lunas (paid). Tolak percobaan ganda ini.'];
                }

                $upd = $pdo->prepare(
                    "UPDATE payments
                     SET payment_status = 'paid', admin_note = :note, verified_by = :aid, verified_at = NOW()
                     WHERE id = :id AND payment_status IN ('unpaid', 'pending_verification')"
                );
                $upd->execute([
                    ':note' => $note !== '' ? mb_substr($note, 0, 500) : 'Pembayaran simulasi diverifikasi oleh admin.',
                    ':aid'  => $adminId,
                    ':id'   => $paymentId,
                ]);
                if ($upd->rowCount() !== 1) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Status pembayaran telah berubah oleh proses lain.'];
                }

                $pdo->commit();
                return ['ok' => true];
            }

            if ($action === 'reject') {
                if (!in_array($pay['payment_status'], ['unpaid', 'pending_verification'], true)) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Pembayaran ini tidak dalam status yang dapat ditolak.'];
                }
                $upd = $pdo->prepare(
                    "UPDATE payments
                     SET payment_status = 'rejected', admin_note = :note, verified_by = :aid, verified_at = NOW()
                     WHERE id = :id AND payment_status IN ('unpaid', 'pending_verification')"
                );
                $upd->execute([
                    ':note' => mb_substr($note, 0, 500),
                    ':aid'  => $adminId,
                    ':id'   => $paymentId,
                ]);
                if ($upd->rowCount() !== 1) {
                    $pdo->rollBack();
                    return ['ok' => false, 'error' => 'Status pembayaran telah berubah oleh proses lain.'];
                }

                $pdo->commit();
                return ['ok' => true];
            }

            // action === 'refund'
            if ($pay['payment_status'] !== 'paid') {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Hanya pembayaran berstatus Lunas yang dapat ditandai Refunded.'];
            }
            $upd = $pdo->prepare(
                "UPDATE payments
                 SET payment_status = 'refunded', admin_note = :note, verified_by = :aid, verified_at = NOW()
                 WHERE id = :id AND payment_status = 'paid'"
            );
            $upd->execute([
                ':note' => mb_substr($note, 0, 500),
                ':aid'  => $adminId,
                ':id'   => $paymentId,
            ]);
            if ($upd->rowCount() !== 1) {
                $pdo->rollBack();
                return ['ok' => false, 'error' => 'Status pembayaran telah berubah oleh proses lain.'];
            }

            $pdo->commit();
            return ['ok' => true];
        } catch (Throwable) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            return ['ok' => false, 'error' => 'Gagal memproses verifikasi pembayaran.'];
        }
    }
}
