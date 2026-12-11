<?php
declare(strict_types=1);

class WorkerController
{
    public static function dashboard(PDO $pdo): void
    {
        require_role('worker');
        $data = WorkerService::getDashboardData($pdo);

        render_view('worker/dashboard', [
            'pageTitle'   => 'Dashboard Worker — MozaRela',
            'headerTitle' => 'Dashboard Worker / Staf Hotel',
            'activeNav'   => 'worker-dashboard',
            'data'        => $data,
        ], 'dashboard');
    }

    public static function arrivals(PDO $pdo): void
    {
        require_role('worker');
        AvailabilityService::expireStalePending($pdo);
        $q = trim((string)($_GET['q'] ?? ''));

        $where = ["r.status = 'confirmed'"];
        $params = [];
        if ($q !== '') {
            $where[] = '(r.booking_code LIKE :q OR u.full_name LIKE :q2 OR rm.room_number LIKE :q3)';
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }

        $sql = "SELECT r.*, u.full_name AS customer_name, u.phone AS customer_phone,
                       rm.room_number, rm.floor_label, rt.name AS room_type_name,
                       (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
                FROM reservations r
                JOIN users u ON u.id = r.user_id
                JOIN rooms rm ON rm.id = r.room_id
                JOIN room_types rt ON rt.id = rm.room_type_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY r.check_in ASC, r.id ASC";
        $st = $pdo->prepare($sql);
        $st->execute($params);

        render_view('worker/arrivals', [
            'pageTitle'   => 'Manajemen Kedatangan (Check-In) — Worker',
            'headerTitle' => 'Manajemen Kedatangan (Check-In)',
            'activeNav'   => 'worker-arrivals',
            'arrivals'    => $st->fetchAll(),
            'q'           => $q,
        ], 'dashboard');
    }

    public static function processCheckIn(PDO $pdo, int $id): void
    {
        $worker = require_role('worker');
        verify_csrf();
        $res = WorkerService::processCheckIn($pdo, $id, (int)$worker['id']);
        flash($res['ok'] ? 'success' : 'danger', $res['ok'] ? 'Check-In tamu berhasil diproses dan tercatat pada log aktivitas.' : $res['error']);
        redirect('/worker/arrivals');
    }

    public static function departures(PDO $pdo): void
    {
        require_role('worker');
        $q = trim((string)($_GET['q'] ?? ''));

        $where = ["r.status = 'checked_in'"];
        $params = [];
        if ($q !== '') {
            $where[] = '(r.booking_code LIKE :q OR u.full_name LIKE :q2 OR rm.room_number LIKE :q3)';
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }

        $sql = "SELECT r.*, u.full_name AS customer_name, u.phone AS customer_phone,
                       rm.room_number, rm.floor_label, rt.name AS room_type_name
                FROM reservations r
                JOIN users u ON u.id = r.user_id
                JOIN rooms rm ON rm.id = r.room_id
                JOIN room_types rt ON rt.id = rm.room_type_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY r.check_out ASC, r.id ASC";
        $st = $pdo->prepare($sql);
        $st->execute($params);

        render_view('worker/departures', [
            'pageTitle'   => 'Manajemen Kepulangan (Check-Out) — Worker',
            'headerTitle' => 'Manajemen Kepulangan (Check-Out)',
            'activeNav'   => 'worker-departures',
            'departures'  => $st->fetchAll(),
            'q'           => $q,
        ], 'dashboard');
    }

    public static function processCheckOut(PDO $pdo, int $id): void
    {
        $worker = require_role('worker');
        verify_csrf();
        $res = WorkerService::processCheckOut($pdo, $id, (int)$worker['id']);
        flash($res['ok'] ? 'success' : 'danger', $res['ok'] ? 'Check-Out berhasil diproses. Status operasional kamar diperbarui menjadi Perlu Dibersihkan.' : $res['error']);
        redirect('/worker/departures');
    }

    public static function rooms(PDO $pdo): void
    {
        require_role('worker');
        $rooms = $pdo->query(
            'SELECT rm.*, rt.name AS room_type_name
             FROM rooms rm
             JOIN room_types rt ON rt.id = rm.room_type_id
             ORDER BY rm.room_number ASC'
        )->fetchAll();

        $issues = $pdo->query(
            'SELECT i.*, rm.room_number, u.full_name AS reporter_name
             FROM room_issue_reports i
             JOIN rooms rm ON rm.id = i.room_id
             JOIN users u ON u.id = i.reported_by
             ORDER BY i.created_at DESC
             LIMIT 15'
        )->fetchAll();

        render_view('worker/rooms', [
            'pageTitle'   => 'Operasional Kamar & Laporan — Worker',
            'headerTitle' => 'Operasional Kamar & Kebersihan',
            'activeNav'   => 'worker-rooms',
            'rooms'       => $rooms,
            'issues'      => $issues,
        ], 'dashboard');
    }

    public static function updateRoomStatus(PDO $pdo): void
    {
        $worker = require_role('worker');
        verify_csrf();
        $roomId = (int)($_POST['room_id'] ?? 0);
        $opStatus = trim((string)($_POST['operational_status'] ?? ''));
        $note = trim((string)($_POST['note'] ?? ''));

        $res = WorkerService::updateRoomOperationalStatus($pdo, $roomId, $opStatus, (int)$worker['id'], $note);
        flash($res['ok'] ? 'success' : 'danger', $res['ok'] ? 'Status operasional kamar berhasil diperbarui.' : $res['error']);
        redirect('/worker/rooms');
    }

    public static function createIssue(PDO $pdo): void
    {
        $worker = require_role('worker');
        verify_csrf();
        $roomId = (int)($_POST['room_id'] ?? 0);
        $issueType = trim((string)($_POST['issue_type'] ?? 'inspection'));
        $desc = trim((string)($_POST['description'] ?? ''));

        $res = WorkerService::createIssueReport($pdo, $roomId, (int)$worker['id'], $issueType, $desc);
        flash($res['ok'] ? 'success' : 'danger', $res['ok'] ? 'Laporan masalah kamar berhasil dikirim ke Administrator.' : $res['error']);
        redirect('/worker/rooms');
    }

    public static function profileForm(): void
    {
        require_role('worker');
        render_view('worker/profile', [
            'pageTitle'   => 'Profil Worker — MozaRela',
            'headerTitle' => 'Profil Staf Hotel',
            'activeNav'   => 'worker-profile',
        ], 'dashboard');
    }

    public static function profileSubmit(PDO $pdo): void
    {
        $worker = require_role('worker');
        verify_csrf();
        $name = trim((string)($_POST['full_name'] ?? ''));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $newPw = (string)($_POST['new_password'] ?? '');

        if (mb_strlen($name) < 2) {
            flash('danger', 'Nama lengkap minimal 2 karakter.');
            redirect('/worker/profile');
        }
        if ($newPw !== '' && strlen($newPw) < 8) {
            flash('danger', 'Kata sandi baru minimal 8 karakter.');
            redirect('/worker/profile');
        }

        if ($newPw !== '') {
            $pdo->prepare('UPDATE users SET full_name = :n, phone = :p, password_hash = :h WHERE id = :id')
                ->execute([':n' => $name, ':p' => $phone ?: null, ':h' => password_hash($newPw, PASSWORD_DEFAULT), ':id' => (int)$worker['id']]);
        } else {
            $pdo->prepare('UPDATE users SET full_name = :n, phone = :p WHERE id = :id')
                ->execute([':n' => $name, ':p' => $phone ?: null, ':id' => (int)$worker['id']]);
        }
        flash('success', 'Profil Worker berhasil diperbarui.');
        redirect('/worker/profile');
    }
}
