<?php
declare(strict_types=1);

class CustomerController
{
    public static function dashboard(PDO $pdo): void
    {
        $user = require_role('customer');
        AvailabilityService::expireStalePending($pdo);
        $uid = (int)$user['id'];

        $st = $pdo->prepare(
            "SELECT
                COUNT(*) AS total,
                SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) AS pending,
                SUM(CASE WHEN status IN ('confirmed','checked_in') THEN 1 ELSE 0 END) AS active,
                SUM(CASE WHEN status = 'checked_out' THEN 1 ELSE 0 END) AS completed
             FROM reservations WHERE user_id = :uid"
        );
        $st->execute([':uid' => $uid]);
        $stats = $st->fetch() ?: ['total' => 0, 'pending' => 0, 'active' => 0, 'completed' => 0];

        $rec = $pdo->prepare(
            "SELECT r.*, rm.room_number, rt.name AS room_type_name,
                    (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
             FROM reservations r
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.user_id = :uid
             ORDER BY r.created_at DESC LIMIT 6"
        );
        $rec->execute([':uid' => $uid]);

        render_view('customer/dashboard', [
            'pageTitle'          => 'Dashboard Pelanggan — MozaRela',
            'headerTitle'        => 'Dashboard Pelanggan',
            'activeNav'          => 'customer-dashboard',
            'stats'              => $stats,
            'recentReservations' => $rec->fetchAll(),
        ], 'dashboard');
    }

    public static function search(PDO $pdo): void
    {
        require_role('customer');
        $today = date('Y-m-d');
        $tomorrow = date('Y-m-d', strtotime('+1 day'));

        $checkIn = trim((string)($_GET['check_in'] ?? $today));
        $checkOut = trim((string)($_GET['check_out'] ?? $tomorrow));
        $guests = max(1, (int)($_GET['guests'] ?? 1));

        $val = AvailabilityService::validateDatesAndGuests($checkIn, $checkOut, $guests);
        $dateErrors = $val['valid'] ? [] : $val['errors'];
        $roomTypes = $val['valid'] ? AvailabilityService::searchRoomTypes($pdo, $checkIn, $checkOut, $guests) : [];

        render_view('customer/search', [
            'pageTitle'   => 'Cari Kamar — MozaRela',
            'headerTitle' => 'Pencarian & Pemilihan Kamar',
            'activeNav'   => 'customer-search',
            'roomTypes'   => $roomTypes,
            'dateErrors'  => $dateErrors,
            'filters'     => ['check_in' => $checkIn, 'check_out' => $checkOut, 'guests' => $guests],
        ], 'dashboard');
    }

    public static function bookForm(PDO $pdo): void
    {
        require_role('customer');
        $roomTypes = $pdo->query("SELECT * FROM room_types WHERE status = 'active' ORDER BY base_price ASC")->fetchAll();
        $old = [
            'room_type_id'     => (int)($_GET['room_type_id'] ?? ($roomTypes[0]['id'] ?? 0)),
            'check_in'         => trim((string)($_GET['check_in'] ?? date('Y-m-d'))),
            'check_out'        => trim((string)($_GET['check_out'] ?? date('Y-m-d', strtotime('+1 day')))),
            'guests'           => max(1, (int)($_GET['guests'] ?? 1)),
            'special_requests' => '',
        ];

        render_view('customer/book', [
            'pageTitle'   => 'Buat Reservasi — MozaRela',
            'headerTitle' => 'Form Reservasi Kamar',
            'activeNav'   => 'customer-search',
            'roomTypes'   => $roomTypes,
            'old'         => $old,
            'errors'      => [],
        ], 'dashboard');
    }

    public static function bookSubmit(PDO $pdo): void
    {
        $user = require_role('customer');
        verify_csrf();

        $roomTypeId = (int)($_POST['room_type_id'] ?? 0);
        $checkIn = trim((string)($_POST['check_in'] ?? ''));
        $checkOut = trim((string)($_POST['check_out'] ?? ''));
        $guests = (int)($_POST['guests'] ?? 1);
        $specialReq = trim((string)($_POST['special_requests'] ?? ''));

        $res = BookingService::createReservation($pdo, (int)$user['id'], $roomTypeId, $checkIn, $checkOut, $guests, $specialReq);
        if (!$res['ok']) {
            $roomTypes = $pdo->query("SELECT * FROM room_types WHERE status = 'active' ORDER BY base_price ASC")->fetchAll();
            render_view('customer/book', [
                'pageTitle'   => 'Buat Reservasi — MozaRela',
                'headerTitle' => 'Form Reservasi Kamar',
                'activeNav'   => 'customer-search',
                'roomTypes'   => $roomTypes,
                'errors'      => $res['errors'],
                'old'         => [
                    'room_type_id'     => $roomTypeId,
                    'check_in'         => $checkIn,
                    'check_out'        => $checkOut,
                    'guests'           => $guests,
                    'special_requests' => $specialReq,
                ],
            ], 'dashboard');
            return;
        }

        flash('success', 'Reservasi berhasil dibuat dengan kode booking ' . $res['booking_code'] . '.');
        redirect('/customer/booking/' . urlencode($res['booking_code']) . '/confirmation');
    }

    public static function confirmation(PDO $pdo, string $code): void
    {
        $user = require_role('customer');
        AvailabilityService::expireStalePending($pdo);

        $stmt = $pdo->prepare(
            'SELECT r.*, rm.room_number, rm.floor_label, rt.name AS room_type_name
             FROM reservations r
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.booking_code = :code AND r.user_id = :uid LIMIT 1'
        );
        $stmt->execute([':code' => $code, ':uid' => (int)$user['id']]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Reservasi Tidak Ditemukan'], 'public');
            return;
        }

        render_view('customer/confirmation', [
            'pageTitle'   => 'Konfirmasi Booking ' . $reservation['booking_code'],
            'headerTitle' => 'Konfirmasi Reservasi',
            'activeNav'   => 'customer-reservations',
            'reservation' => $reservation,
        ], 'dashboard');
    }

    public static function paymentForm(PDO $pdo, string $code): void
    {
        $user = require_role('customer');
        AvailabilityService::expireStalePending($pdo);

        $stmt = $pdo->prepare('SELECT * FROM reservations WHERE booking_code = :code AND user_id = :uid LIMIT 1');
        $stmt->execute([':code' => $code, ':uid' => (int)$user['id']]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Reservasi Tidak Ditemukan'], 'public');
            return;
        }

        $pStmt = $pdo->prepare('SELECT * FROM payments WHERE reservation_id = :rid ORDER BY created_at DESC');
        $pStmt->execute([':rid' => (int)$reservation['id']]);
        $payments = $pStmt->fetchAll();

        $hasPaid = false;
        foreach ($payments as $p) {
            if ($p['payment_status'] === 'paid') {
                $hasPaid = true;
                break;
            }
        }

        render_view('customer/payment', [
            'pageTitle'   => 'Pembayaran Simulasi — ' . $reservation['booking_code'],
            'headerTitle' => 'Pembayaran Simulasi',
            'activeNav'   => 'customer-reservations',
            'reservation' => $reservation,
            'payments'    => $payments,
            'hasPaid'     => $hasPaid,
        ], 'dashboard');
    }

    public static function paymentSubmit(PDO $pdo, string $code): void
    {
        $user = require_role('customer');
        verify_csrf();

        $stmt = $pdo->prepare('SELECT id FROM reservations WHERE booking_code = :code AND user_id = :uid LIMIT 1');
        $stmt->execute([':code' => $code, ':uid' => (int)$user['id']]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            flash('danger', 'Reservasi tidak ditemukan.');
            redirect('/customer/reservations');
        }

        $method = (string)($_POST['payment_method'] ?? '');
        $ref = trim((string)($_POST['reference_code'] ?? ''));
        $note = trim((string)($_POST['customer_note'] ?? ''));

        $res = PaymentService::createAttempt($pdo, (int)$reservation['id'], (int)$user['id'], $method, $ref, $note);
        if (!$res['ok']) {
            flash('danger', $res['error']);
            redirect('/customer/booking/' . urlencode($code) . '/payment');
        }

        flash('success', 'Pembayaran simulasi berhasil dikirim dengan referensi ' . $res['reference_code'] . '. Menunggu verifikasi admin.');
        redirect('/customer/payments/' . (int)$res['payment_id']);
    }

    public static function paymentDetail(PDO $pdo, int $id): void
    {
        $user = require_role('customer');
        $stmt = $pdo->prepare(
            'SELECT p.*, r.booking_code
             FROM payments p
             JOIN reservations r ON r.id = p.reservation_id
             WHERE p.id = :id AND r.user_id = :uid LIMIT 1'
        );
        $stmt->execute([':id' => $id, ':uid' => (int)$user['id']]);
        $payment = $stmt->fetch();

        if (!$payment) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Pembayaran Tidak Ditemukan'], 'public');
            return;
        }

        render_view('customer/payment_detail', [
            'pageTitle'   => 'Detail Pembayaran #' . $id,
            'headerTitle' => 'Detail Pembayaran',
            'activeNav'   => 'customer-reservations',
            'payment'     => $payment,
        ], 'dashboard');
    }

    public static function reservations(PDO $pdo): void
    {
        $user = require_role('customer');
        AvailabilityService::expireStalePending($pdo);

        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));

        $where = ['r.user_id = :uid'];
        $params = [':uid' => (int)$user['id']];
        if ($q !== '') {
            $where[] = 'r.booking_code LIKE :q';
            $params[':q'] = '%' . $q . '%';
        }
        if ($status !== '') {
            $where[] = 'r.status = :st';
            $params[':st'] = $status;
        }

        $sql = "SELECT r.*, rm.room_number, rt.name AS room_type_name,
                       (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
                FROM reservations r
                JOIN rooms rm ON rm.id = r.room_id
                JOIN room_types rt ON rt.id = rm.room_type_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render_view('customer/reservations', [
            'pageTitle'    => 'Riwayat Reservasi — MozaRela',
            'headerTitle'  => 'Riwayat Reservasi',
            'activeNav'    => 'customer-reservations',
            'reservations' => $stmt->fetchAll(),
            'filters'      => ['q' => $q, 'status' => $status],
        ], 'dashboard');
    }

    public static function reservationDetail(PDO $pdo, int $id): void
    {
        $user = require_role('customer');
        AvailabilityService::expireStalePending($pdo);

        $stmt = $pdo->prepare(
            'SELECT r.*, rm.room_number, rm.floor_label, rt.name AS room_type_name
             FROM reservations r
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.id = :id AND r.user_id = :uid LIMIT 1'
        );
        $stmt->execute([':id' => $id, ':uid' => (int)$user['id']]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Reservasi Tidak Ditemukan'], 'public');
            return;
        }

        $pStmt = $pdo->prepare('SELECT * FROM payments WHERE reservation_id = :rid ORDER BY created_at DESC');
        $pStmt->execute([':rid' => $id]);

        render_view('customer/reservation_detail', [
            'pageTitle'   => 'Detail Reservasi ' . $reservation['booking_code'],
            'headerTitle' => 'Detail Reservasi',
            'activeNav'   => 'customer-reservations',
            'reservation' => $reservation,
            'payments'    => $pStmt->fetchAll(),
        ], 'dashboard');
    }

    public static function cancelReservation(PDO $pdo, int $id): void
    {
        $user = require_role('customer');
        verify_csrf();
        $reason = trim((string)($_POST['reason'] ?? ''));

        $res = BookingService::cancelByCustomer($pdo, $id, (int)$user['id'], $reason);
        if (!$res['ok']) {
            flash('danger', $res['error']);
        } else {
            flash('success', 'Reservasi berhasil dibatalkan. Unit kamar telah dilepaskan kembali.');
        }
        redirect('/customer/reservations/' . $id);
    }

    public static function profileForm(): void
    {
        require_role('customer');
        render_view('customer/profile', [
            'pageTitle'   => 'Profil & Pengaturan — MozaRela',
            'headerTitle' => 'Profil & Pengaturan Akun',
            'activeNav'   => 'customer-profile',
        ], 'dashboard');
    }

    public static function profileSubmit(PDO $pdo): void
    {
        $user = require_role('customer');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'update_profile') {
            $name = trim((string)($_POST['full_name'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            if (mb_strlen($name) < 2) {
                flash('danger', 'Nama lengkap minimal 2 karakter.');
                redirect('/customer/profile');
            }
            $upd = $pdo->prepare('UPDATE users SET full_name = :n, phone = :p WHERE id = :id');
            $upd->execute([
                ':n'  => mb_substr($name, 0, 120),
                ':p'  => $phone !== '' ? mb_substr($phone, 0, 32) : null,
                ':id' => (int)$user['id'],
            ]);
            flash('success', 'Profil Anda berhasil diperbarui.');
            redirect('/customer/profile');
        }

        if ($action === 'change_password') {
            $cur = (string)($_POST['current_password'] ?? '');
            $new = (string)($_POST['new_password'] ?? '');
            $conf = (string)($_POST['confirm_password'] ?? '');

            $row = $pdo->prepare('SELECT password_hash FROM users WHERE id = :id LIMIT 1');
            $row->execute([':id' => (int)$user['id']]);
            $hash = (string)$row->fetchColumn();

            if (!password_verify($cur, $hash)) {
                flash('danger', 'Kata sandi saat ini tidak sesuai.');
                redirect('/customer/profile');
            }
            if (strlen($new) < 8 || $new !== $conf) {
                flash('danger', 'Kata sandi baru minimal 8 karakter dan harus cocok dengan konfirmasi.');
                redirect('/customer/profile');
            }
            $upd = $pdo->prepare('UPDATE users SET password_hash = :h WHERE id = :id');
            $upd->execute([':h' => password_hash($new, PASSWORD_DEFAULT), ':id' => (int)$user['id']]);
            flash('success', 'Kata sandi berhasil diperbarui.');
            redirect('/customer/profile');
        }

        redirect('/customer/profile');
    }
}
