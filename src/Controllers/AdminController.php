<?php
declare(strict_types=1);

class AdminController
{
    public static function dashboard(PDO $pdo): void
    {
        require_role('admin');
        $stats = ReportService::getAdminDashboardStats($pdo);

        render_view('admin/dashboard', [
            'pageTitle'   => 'Dashboard Admin — MozaRela',
            'headerTitle' => 'Dashboard Administrator',
            'activeNav'   => 'admin-dashboard',
            'stats'       => $stats,
        ], 'dashboard');
    }

    public static function roomTypes(PDO $pdo): void
    {
        require_role('admin');
        $roomTypes = $pdo->query(
            'SELECT rt.*, (SELECT COUNT(*) FROM rooms rm WHERE rm.room_type_id = rt.id) AS unit_count
             FROM room_types rt ORDER BY rt.id ASC'
        )->fetchAll();
        $allAmenities = $pdo->query('SELECT * FROM amenities ORDER BY name ASC')->fetchAll();

        $editRoomType = null;
        $editAmenityIds = [];
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM room_types WHERE id = :id LIMIT 1');
            $st->execute([':id' => $editId]);
            $editRoomType = $st->fetch() ?: null;
            if ($editRoomType) {
                $amSt = $pdo->prepare('SELECT amenity_id FROM room_type_amenities WHERE room_type_id = :id');
                $amSt->execute([':id' => $editId]);
                $editAmenityIds = array_map('intval', $amSt->fetchAll(PDO::FETCH_COLUMN));
            }
        }

        render_view('admin/room_types', [
            'pageTitle'      => 'Manajemen Tipe Kamar — Admin',
            'headerTitle'    => 'Manajemen Tipe Kamar',
            'activeNav'      => 'admin-room-types',
            'roomTypes'      => $roomTypes,
            'allAmenities'   => $allAmenities,
            'editRoomType'   => $editRoomType,
            'editAmenityIds' => $editAmenityIds,
        ], 'dashboard');
    }

    public static function roomTypesSubmit(PDO $pdo): void
    {
        require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'create' || $action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $name = trim((string)($_POST['name'] ?? ''));
            $slugRaw = trim((string)($_POST['slug'] ?? ''));
            $slug = strtolower(preg_replace('/[^a-z0-9]+/i', '-', $slugRaw !== '' ? $slugRaw : $name));
            $slug = trim($slug, '-');
            $maxGuests = (int)($_POST['max_guests'] ?? 0);
            $basePrice = (float)($_POST['base_price'] ?? -1);
            $status = in_array($_POST['status'] ?? '', ['active', 'inactive'], true) ? $_POST['status'] : 'active';
            $desc = trim((string)($_POST['description'] ?? ''));
            $amenityIds = array_map('intval', (array)($_POST['amenity_ids'] ?? []));

            if ($name === '' || $slug === '' || $maxGuests < 1 || $basePrice < 0) {
                flash('danger', 'Validasi gagal: nama wajib diisi, kapasitas minimal 1 tamu, dan harga tidak boleh negatif.');
                redirect('/admin/room-types' . ($action === 'update' ? '?edit=' . $id : ''));
            }

            try {
                if ($action === 'create') {
                    $ins = $pdo->prepare('INSERT INTO room_types (slug, name, description, max_guests, base_price, status) VALUES (:s, :n, :d, :g, :p, :st)');
                    $ins->execute([':s' => $slug, ':n' => $name, ':d' => $desc ?: null, ':g' => $maxGuests, ':p' => $basePrice, ':st' => $status]);
                    $id = (int)$pdo->lastInsertId();
                    flash('success', 'Tipe kamar baru berhasil ditambahkan.');
                } else {
                    $upd = $pdo->prepare('UPDATE room_types SET slug = :s, name = :n, description = :d, max_guests = :g, base_price = :p, status = :st WHERE id = :id');
                    $upd->execute([':s' => $slug, ':n' => $name, ':d' => $desc ?: null, ':g' => $maxGuests, ':p' => $basePrice, ':st' => $status, ':id' => $id]);
                    flash('success', 'Tipe kamar berhasil diperbarui.');
                }

                // Sync amenities
                $pdo->prepare('DELETE FROM room_type_amenities WHERE room_type_id = :id')->execute([':id' => $id]);
                $linkStmt = $pdo->prepare('INSERT IGNORE INTO room_type_amenities (room_type_id, amenity_id) VALUES (:rt, :am)');
                foreach ($amenityIds as $amId) {
                    if ($amId > 0) {
                        $linkStmt->execute([':rt' => $id, ':am' => $amId]);
                    }
                }
            } catch (PDOException) {
                flash('danger', 'Gagal menyimpan tipe kamar. Pastikan slug URL bersifat unik.');
            }
            redirect('/admin/room-types');
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $refRooms = (int)$pdo->query("SELECT COUNT(*) FROM rooms WHERE room_type_id = {$id}")->fetchColumn();
            if ($refRooms > 0) {
                // Safe archive instead of hard delete to preserve referential integrity
                $pdo->prepare("UPDATE room_types SET status = 'inactive' WHERE id = :id")->execute([':id' => $id]);
                flash('warning', 'Tipe kamar masih memiliki unit kamar terkait sehingga tidak dihapus fisik, melainkan diarsipkan (nonaktif).');
            } else {
                $pdo->prepare('DELETE FROM room_type_amenities WHERE room_type_id = :id')->execute([':id' => $id]);
                $pdo->prepare('DELETE FROM room_images WHERE room_type_id = :id')->execute([':id' => $id]);
                $pdo->prepare('DELETE FROM room_types WHERE id = :id')->execute([':id' => $id]);
                flash('success', 'Tipe kamar berhasil dihapus.');
            }
            redirect('/admin/room-types');
        }

        redirect('/admin/room-types');
    }

    public static function rooms(PDO $pdo): void
    {
        require_role('admin');
        $rooms = $pdo->query(
            'SELECT rm.*, rt.name AS room_type_name
             FROM rooms rm
             JOIN room_types rt ON rt.id = rm.room_type_id
             ORDER BY rm.room_number ASC'
        )->fetchAll();
        $roomTypes = $pdo->query('SELECT id, name FROM room_types ORDER BY name ASC')->fetchAll();

        $editRoom = null;
        $editId = (int)($_GET['edit'] ?? 0);
        if ($editId > 0) {
            $st = $pdo->prepare('SELECT * FROM rooms WHERE id = :id LIMIT 1');
            $st->execute([':id' => $editId]);
            $editRoom = $st->fetch() ?: null;
        }

        render_view('admin/rooms', [
            'pageTitle'   => 'Manajemen Unit Kamar — Admin',
            'headerTitle' => 'Manajemen Unit Kamar',
            'activeNav'   => 'admin-rooms',
            'rooms'       => $rooms,
            'roomTypes'   => $roomTypes,
            'editRoom'    => $editRoom,
        ], 'dashboard');
    }

    public static function roomsSubmit(PDO $pdo): void
    {
        require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'create' || $action === 'update') {
            $id = (int)($_POST['id'] ?? 0);
            $num = trim((string)($_POST['room_number'] ?? ''));
            $rtId = (int)($_POST['room_type_id'] ?? 0);
            $floor = trim((string)($_POST['floor_label'] ?? ''));
            $status = in_array($_POST['status'] ?? '', ['active', 'maintenance', 'inactive'], true) ? $_POST['status'] : 'active';
            $notes = trim((string)($_POST['notes'] ?? ''));

            if ($num === '' || $rtId <= 0) {
                flash('danger', 'Nomor kamar dan tipe kamar wajib diisi.');
                redirect('/admin/rooms');
            }

            try {
                if ($action === 'create') {
                    $ins = $pdo->prepare('INSERT INTO rooms (room_number, room_type_id, floor_label, status, notes) VALUES (:n, :rt, :fl, :st, :nt)');
                    $ins->execute([':n' => $num, ':rt' => $rtId, ':fl' => $floor ?: null, ':st' => $status, ':nt' => $notes ?: null]);
                    flash('success', "Unit kamar {$num} berhasil ditambahkan.");
                } else {
                    $upd = $pdo->prepare('UPDATE rooms SET room_number = :n, room_type_id = :rt, floor_label = :fl, status = :st, notes = :nt WHERE id = :id');
                    $upd->execute([':n' => $num, ':rt' => $rtId, ':fl' => $floor ?: null, ':st' => $status, ':nt' => $notes ?: null, ':id' => $id]);
                    flash('success', "Unit kamar {$num} berhasil diperbarui.");
                }
            } catch (PDOException) {
                flash('danger', 'Gagal menyimpan unit kamar. Nomor kamar sudah digunakan.');
            }
            redirect('/admin/rooms');
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $refRes = (int)$pdo->query("SELECT COUNT(*) FROM reservations WHERE room_id = {$id}")->fetchColumn();
            if ($refRes > 0) {
                $pdo->prepare("UPDATE rooms SET status = 'inactive' WHERE id = :id")->execute([':id' => $id]);
                flash('warning', 'Unit kamar memiliki riwayat reservasi sehingga dinonaktifkan agar riwayat tetap terjaga.');
            } else {
                $pdo->prepare('DELETE FROM rooms WHERE id = :id')->execute([':id' => $id]);
                flash('success', 'Unit kamar berhasil dihapus.');
            }
            redirect('/admin/rooms');
        }

        redirect('/admin/rooms');
    }

    public static function amenities(PDO $pdo): void
    {
        require_role('admin');
        $amenities = $pdo->query('SELECT * FROM amenities ORDER BY name ASC')->fetchAll();
        $facilities = $pdo->query('SELECT * FROM hotel_facilities ORDER BY display_order ASC, id ASC')->fetchAll();

        render_view('admin/amenities', [
            'pageTitle'   => 'Manajemen Fasilitas — Admin',
            'headerTitle' => 'Manajemen Fasilitas & Amenities',
            'activeNav'   => 'admin-amenities',
            'amenities'   => $amenities,
            'facilities'  => $facilities,
        ], 'dashboard');
    }

    public static function amenitiesSubmit(PDO $pdo): void
    {
        require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'create_amenity') {
            $name = trim((string)($_POST['name'] ?? ''));
            $icon = trim((string)($_POST['icon_key'] ?? 'sparkles'));
            $desc = trim((string)($_POST['description'] ?? ''));
            if ($name === '') {
                flash('danger', 'Nama amenity wajib diisi.');
                redirect('/admin/amenities');
            }
            try {
                $ins = $pdo->prepare('INSERT INTO amenities (name, icon_key, description) VALUES (:n, :i, :d)');
                $ins->execute([':n' => $name, ':i' => $icon ?: 'sparkles', ':d' => $desc ?: null]);
                flash('success', 'Amenity kamar berhasil ditambahkan.');
            } catch (PDOException) {
                flash('danger', 'Amenity dengan nama tersebut sudah ada.');
            }
            redirect('/admin/amenities');
        }

        if ($action === 'delete_amenity') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare('DELETE FROM room_type_amenities WHERE amenity_id = :id')->execute([':id' => $id]);
            $pdo->prepare('DELETE FROM amenities WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Amenity berhasil dihapus.');
            redirect('/admin/amenities');
        }

        if ($action === 'create_facility') {
            $name = trim((string)($_POST['name'] ?? ''));
            $icon = trim((string)($_POST['icon_key'] ?? 'sparkles'));
            $desc = trim((string)($_POST['description'] ?? ''));
            if ($name === '') {
                flash('danger', 'Nama fasilitas hotel wajib diisi.');
                redirect('/admin/amenities');
            }
            $imgPath = null;
            if (!empty($_FILES['image']) && ($_FILES['image']['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_NO_FILE) {
                $up = handle_image_upload($_FILES['image']);
                if (!$up['ok']) {
                    flash('danger', $up['error']);
                    redirect('/admin/amenities');
                }
                $imgPath = $up['path'];
            }
            $ins = $pdo->prepare("INSERT INTO hotel_facilities (name, description, icon_key, image_path, status) VALUES (:n, :d, :i, :img, 'active')");
            $ins->execute([':n' => $name, ':d' => $desc ?: null, ':i' => $icon ?: 'sparkles', ':img' => $imgPath]);
            flash('success', 'Fasilitas umum hotel berhasil ditambahkan.');
            redirect('/admin/amenities');
        }

        if ($action === 'toggle_facility') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare("UPDATE hotel_facilities SET status = IF(status='active','inactive','active') WHERE id = :id")->execute([':id' => $id]);
            flash('success', 'Status fasilitas hotel diperbarui.');
            redirect('/admin/amenities');
        }

        if ($action === 'delete_facility') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare('DELETE FROM hotel_facilities WHERE id = :id')->execute([':id' => $id]);
            flash('success', 'Fasilitas umum hotel berhasil dihapus.');
            redirect('/admin/amenities');
        }

        redirect('/admin/amenities');
    }

    public static function gallery(PDO $pdo): void
    {
        require_role('admin');
        $roomTypes = $pdo->query('SELECT id, name FROM room_types ORDER BY name ASC')->fetchAll();
        $images = $pdo->query(
            'SELECT ri.*, rt.name AS room_type_name
             FROM room_images ri
             JOIN room_types rt ON rt.id = ri.room_type_id
             ORDER BY ri.room_type_id ASC, ri.is_primary DESC, ri.sort_order ASC, ri.id DESC'
        )->fetchAll();

        render_view('admin/gallery', [
            'pageTitle'   => 'Manajemen Galeri Foto — Admin',
            'headerTitle' => 'Manajemen Galeri Foto Kamar',
            'activeNav'   => 'admin-gallery',
            'roomTypes'   => $roomTypes,
            'images'      => $images,
        ], 'dashboard');
    }

    public static function gallerySubmit(PDO $pdo): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'upload') {
            $rtId = (int)($_POST['room_type_id'] ?? 0);
            $alt = trim((string)($_POST['alt_text'] ?? ''));
            $sort = max(0, (int)($_POST['sort_order'] ?? 0));
            $isPrimary = !empty($_POST['is_primary']) ? 1 : 0;

            if ($rtId <= 0 || empty($_FILES['image'])) {
                flash('danger', 'Pilih tipe kamar dan file gambar yang valid.');
                redirect('/admin/gallery');
            }

            $up = handle_image_upload($_FILES['image']);
            if (!$up['ok']) {
                flash('danger', $up['error']);
                redirect('/admin/gallery');
            }

            if ($isPrimary === 1) {
                $pdo->prepare('UPDATE room_images SET is_primary = 0 WHERE room_type_id = :rt')->execute([':rt' => $rtId]);
            }

            $ins = $pdo->prepare(
                'INSERT INTO room_images (room_type_id, image_path, alt_text, sort_order, is_primary, uploaded_by)
                 VALUES (:rt, :path, :alt, :ord, :prim, :uid)'
            );
            $ins->execute([
                ':rt'   => $rtId,
                ':path' => $up['path'],
                ':alt'  => $alt ?: null,
                ':ord'  => $sort,
                ':prim' => $isPrimary,
                ':uid'  => (int)$admin['id'],
            ]);
            flash('success', 'Foto kamar berhasil diunggah.');
            redirect('/admin/gallery');
        }

        if ($action === 'set_primary') {
            $id = (int)($_POST['id'] ?? 0);
            $st = $pdo->prepare('SELECT room_type_id FROM room_images WHERE id = :id LIMIT 1');
            $st->execute([':id' => $id]);
            $rtId = (int)$st->fetchColumn();
            if ($rtId > 0) {
                $pdo->prepare('UPDATE room_images SET is_primary = 0 WHERE room_type_id = :rt')->execute([':rt' => $rtId]);
                $pdo->prepare('UPDATE room_images SET is_primary = 1 WHERE id = :id')->execute([':id' => $id]);
                flash('success', 'Gambar utama tipe kamar diperbarui.');
            }
            redirect('/admin/gallery');
        }

        if ($action === 'delete') {
            $id = (int)($_POST['id'] ?? 0);
            $st = $pdo->prepare('SELECT image_path FROM room_images WHERE id = :id LIMIT 1');
            $st->execute([':id' => $id]);
            $path = $st->fetchColumn();
            if ($path) {
                delete_uploaded_image((string)$path);
                $pdo->prepare('DELETE FROM room_images WHERE id = :id')->execute([':id' => $id]);
                flash('success', 'Foto kamar berhasil dihapus.');
            }
            redirect('/admin/gallery');
        }

        redirect('/admin/gallery');
    }

    public static function reservations(PDO $pdo): void
    {
        require_role('admin');
        AvailabilityService::expireStalePending($pdo);

        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));

        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(r.booking_code LIKE :q OR u.full_name LIKE :q2 OR u.email LIKE :q3)';
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }
        if ($status !== '') {
            $where[] = 'r.status = :st';
            $params[':st'] = $status;
        }

        $sql = "SELECT r.*, u.full_name AS customer_name, u.email AS customer_email,
                       rm.room_number, rt.name AS room_type_name,
                       (SELECT p.payment_status FROM payments p WHERE p.reservation_id = r.id ORDER BY p.id DESC LIMIT 1) AS latest_payment_status
                FROM reservations r
                JOIN users u ON u.id = r.user_id
                JOIN rooms rm ON rm.id = r.room_id
                JOIN room_types rt ON rt.id = rm.room_type_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY r.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render_view('admin/reservations', [
            'pageTitle'    => 'Manajemen Reservasi — Admin',
            'headerTitle'  => 'Manajemen Reservasi',
            'activeNav'    => 'admin-reservations',
            'reservations' => $stmt->fetchAll(),
            'filters'      => ['q' => $q, 'status' => $status],
        ], 'dashboard');
    }

    public static function reservationDetail(PDO $pdo, int $id): void
    {
        require_role('admin');
        AvailabilityService::expireStalePending($pdo);

        $stmt = $pdo->prepare(
            'SELECT r.*, u.full_name AS customer_name, u.email AS customer_email, u.phone AS customer_phone,
                    rm.room_number, rm.floor_label, rt.name AS room_type_name
             FROM reservations r
             JOIN users u ON u.id = r.user_id
             JOIN rooms rm ON rm.id = r.room_id
             JOIN room_types rt ON rt.id = rm.room_type_id
             WHERE r.id = :id LIMIT 1'
        );
        $stmt->execute([':id' => $id]);
        $reservation = $stmt->fetch();

        if (!$reservation) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Reservasi Tidak Ditemukan'], 'public');
            return;
        }

        $pStmt = $pdo->prepare('SELECT * FROM payments WHERE reservation_id = :rid ORDER BY created_at DESC');
        $pStmt->execute([':rid' => $id]);

        render_view('admin/reservation_detail', [
            'pageTitle'   => 'Proses Reservasi ' . $reservation['booking_code'],
            'headerTitle' => 'Detail & Pemrosesan Reservasi',
            'activeNav'   => 'admin-reservations',
            'reservation' => $reservation,
            'payments'    => $pStmt->fetchAll(),
        ], 'dashboard');
    }

    public static function reservationStatusSubmit(PDO $pdo, int $id): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $target = trim((string)($_POST['target_status'] ?? ''));
        $reason = isset($_POST['reason']) ? trim((string)$_POST['reason']) : null;

        $res = BookingService::transitionByAdmin($pdo, $id, $target, $reason, (int)$admin['id']);
        if (!$res['ok']) {
            flash('danger', $res['error']);
        } else {
            flash('success', "Status reservasi berhasil diubah menjadi '{$target}'.");
        }
        redirect('/admin/reservations/' . $id);
    }

    public static function payments(PDO $pdo): void
    {
        require_role('admin');
        $q = trim((string)($_GET['q'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));

        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.reference_code LIKE :q OR r.booking_code LIKE :q2 OR u.full_name LIKE :q3)';
            $like = '%' . $q . '%';
            $params[':q'] = $like;
            $params[':q2'] = $like;
            $params[':q3'] = $like;
        }
        if ($status !== '') {
            $where[] = 'p.payment_status = :st';
            $params[':st'] = $status;
        }

        $sql = "SELECT p.*, r.booking_code, u.full_name AS customer_name
                FROM payments p
                JOIN reservations r ON r.id = p.reservation_id
                JOIN users u ON u.id = r.user_id
                WHERE " . implode(' AND ', $where) . "
                ORDER BY p.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render_view('admin/payments', [
            'pageTitle'   => 'Verifikasi Pembayaran — Admin',
            'headerTitle' => 'Verifikasi Pembayaran Simulasi',
            'activeNav'   => 'admin-payments',
            'payments'    => $stmt->fetchAll(),
            'filters'     => ['q' => $q, 'status' => $status],
        ], 'dashboard');
    }

    public static function paymentsSubmit(PDO $pdo): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $paymentId = (int)($_POST['payment_id'] ?? 0);
        $action = (string)($_POST['action'] ?? '');
        $note = trim((string)($_POST['admin_note'] ?? ''));

        $res = PaymentService::processVerification($pdo, $paymentId, (int)$admin['id'], $action, $note);
        if (!$res['ok']) {
            flash('danger', $res['error']);
        } else {
            flash('success', 'Status pembayaran berhasil diperbarui.');
        }
        redirect('/admin/payments');
    }

    public static function customers(PDO $pdo): void
    {
        require_role('admin');
        $q = trim((string)($_GET['q'] ?? ''));
        $where = ["u.role = 'customer'"];
        $params = [];
        if ($q !== '') {
            $where[] = '(u.full_name LIKE :q OR u.email LIKE :q2)';
            $params[':q'] = '%' . $q . '%';
            $params[':q2'] = '%' . $q . '%';
        }

        $sql = "SELECT u.*, (SELECT COUNT(*) FROM reservations r WHERE r.user_id = u.id) AS booking_count
                FROM users u
                WHERE " . implode(' AND ', $where) . "
                ORDER BY u.created_at DESC";
        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);

        render_view('admin/customers', [
            'pageTitle'   => 'Manajemen Pelanggan — Admin',
            'headerTitle' => 'Manajemen Pelanggan',
            'activeNav'   => 'admin-customers',
            'customers'   => $stmt->fetchAll(),
            'q'           => $q,
        ], 'dashboard');
    }

    public static function customersSubmit(PDO $pdo): void
    {
        require_role('admin');
        verify_csrf();
        $id = (int)($_POST['id'] ?? 0);
        $pdo->prepare("UPDATE users SET account_status = IF(account_status='active','inactive','active') WHERE id = :id AND role = 'customer'")->execute([':id' => $id]);
        flash('success', 'Status akun pelanggan berhasil diubah.');
        redirect('/admin/customers');
    }

    public static function workers(PDO $pdo): void
    {
        require_role('admin');
        $workers = $pdo->query("SELECT id, full_name, email, phone, account_status, last_login_at, created_at FROM users WHERE role = 'worker' ORDER BY created_at DESC")->fetchAll();
        $issues = $pdo->query(
            'SELECT i.*, rm.room_number, u.full_name AS reporter_name
             FROM room_issue_reports i
             JOIN rooms rm ON rm.id = i.room_id
             JOIN users u ON u.id = i.reported_by
             ORDER BY FIELD(i.status, "open", "in_progress", "resolved"), i.created_at DESC'
        )->fetchAll();
        $logs = $pdo->query(
            'SELECT l.*, u.full_name AS actor_name
             FROM worker_activity_logs l
             JOIN users u ON u.id = l.user_id
             ORDER BY l.created_at DESC LIMIT 20'
        )->fetchAll();

        render_view('admin/workers', [
            'pageTitle'   => 'Manajemen Worker & Operasional — Admin',
            'headerTitle' => 'Manajemen Worker & Laporan Operasional',
            'activeNav'   => 'admin-workers',
            'workers'     => $workers,
            'issues'      => $issues,
            'logs'        => $logs,
        ], 'dashboard');
    }

    public static function workersSubmit(PDO $pdo): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'create_worker') {
            $name = trim((string)($_POST['full_name'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $pass = (string)($_POST['password'] ?? '');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
                flash('danger', 'Nama, email valid, dan kata sandi minimal 8 karakter wajib diisi.');
                redirect('/admin/workers');
            }
            try {
                $ins = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role, account_status) VALUES (:n,:e,:p,:h,'worker','active')");
                $ins->execute([':n' => $name, ':e' => $email, ':p' => $phone ?: null, ':h' => password_hash($pass, PASSWORD_DEFAULT)]);
                flash('success', "Akun Worker / Staf Hotel ({$email}) berhasil dibuat.");
            } catch (PDOException) {
                flash('danger', 'Email sudah terdaftar.');
            }
            redirect('/admin/workers');
        }

        if ($action === 'toggle_worker_status') {
            $id = (int)($_POST['id'] ?? 0);
            $pdo->prepare("UPDATE users SET account_status = IF(account_status='active','inactive','active') WHERE id = :id AND role = 'worker'")->execute([':id' => $id]);
            flash('success', 'Status akun Worker berhasil diperbarui.');
            redirect('/admin/workers');
        }

        if ($action === 'update_issue') {
            $issueId = (int)($_POST['issue_id'] ?? 0);
            $status = trim((string)($_POST['status'] ?? ''));
            $note = trim((string)($_POST['admin_note'] ?? ''));
            $res = WorkerService::updateIssueStatusByAdmin($pdo, $issueId, (int)$admin['id'], $status, $note);
            flash($res['ok'] ? 'success' : 'danger', $res['ok'] ? 'Status laporan masalah kamar berhasil diperbarui.' : $res['error']);
            redirect('/admin/workers');
        }

        redirect('/admin/workers');
    }

    public static function users(PDO $pdo): void
    {
        require_role('admin');
        $users = $pdo->query('SELECT id, full_name, email, phone, role, account_status, last_login_at, created_at FROM users ORDER BY role ASC, created_at DESC')->fetchAll();

        render_view('admin/users', [
            'pageTitle'   => 'Manajemen Pengguna — Admin',
            'headerTitle' => 'Manajemen Pengguna & Hak Akses',
            'activeNav'   => 'admin-users',
            'users'       => $users,
        ], 'dashboard');
    }

    public static function usersSubmit(PDO $pdo): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'create') {
            $name = trim((string)($_POST['full_name'] ?? ''));
            $email = strtolower(trim((string)($_POST['email'] ?? '')));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $role = in_array($_POST['role'] ?? '', ['admin', 'worker', 'customer'], true) ? $_POST['role'] : 'customer';
            $pass = (string)($_POST['password'] ?? '');

            if ($name === '' || !filter_var($email, FILTER_VALIDATE_EMAIL) || strlen($pass) < 8) {
                flash('danger', 'Nama, email valid, dan kata sandi minimal 8 karakter wajib diisi.');
                redirect('/admin/users');
            }
            try {
                $ins = $pdo->prepare("INSERT INTO users (full_name, email, phone, password_hash, role, account_status) VALUES (:n,:e,:p,:h,:r,'active')");
                $ins->execute([':n' => $name, ':e' => $email, ':p' => $phone ?: null, ':h' => password_hash($pass, PASSWORD_DEFAULT), ':r' => $role]);
                flash('success', "Akun {$role} ({$email}) berhasil dibuat.");
            } catch (PDOException) {
                flash('danger', 'Email sudah terdaftar.');
            }
            redirect('/admin/users');
        }

        $id = (int)($_POST['id'] ?? 0);
        if ($id === (int)$admin['id']) {
            flash('danger', 'Anda tidak dapat mengubah role atau menonaktifkan akun Anda sendiri.');
            redirect('/admin/users');
        }

        if ($action === 'set_role') {
            $newRole = in_array($_POST['role'] ?? '', ['admin', 'worker', 'customer'], true) ? $_POST['role'] : '';
            if ($newRole !== '') {
                $pdo->prepare('UPDATE users SET role = :r WHERE id = :id')->execute([':r' => $newRole, ':id' => $id]);
                flash('success', 'Role pengguna berhasil diperbarui menjadi ' . role_label($newRole) . '.');
            }
        } elseif ($action === 'toggle_role') {
            $pdo->prepare("UPDATE users SET role = IF(role='admin','customer','admin') WHERE id = :id")->execute([':id' => $id]);
            flash('success', 'Role pengguna berhasil diperbarui.');
        } elseif ($action === 'toggle_status') {
            $pdo->prepare("UPDATE users SET account_status = IF(account_status='active','inactive','active') WHERE id = :id")->execute([':id' => $id]);
            flash('success', 'Status akun pengguna berhasil diperbarui.');
        }
        redirect('/admin/users');
    }

    public static function reports(PDO $pdo): void
    {
        require_role('admin');
        $dateFrom = trim((string)($_GET['date_from'] ?? ''));
        $dateTo = trim((string)($_GET['date_to'] ?? ''));
        $status = trim((string)($_GET['status'] ?? ''));
        $rtId = (int)($_GET['room_type_id'] ?? 0);

        $report = ReportService::getFilteredReport($pdo, $dateFrom ?: null, $dateTo ?: null, $status ?: null, $rtId > 0 ? $rtId : null);

        if (($_GET['export'] ?? '') === 'csv') {
            $csvSafe = static function ($val): string {
                $str = (string)$val;
                return preg_match('/^[=+\-@\t\r]/', $str) ? ("'" . $str) : $str;
            };
            header('Content-Type: text/csv; charset=utf-8');
            header('Content-Disposition: attachment; filename="laporan_mozarela_' . date('Ymd_His') . '.csv"');
            $out = fopen('php://output', 'w');
            fputcsv($out, ['Kode Booking', 'Pelanggan', 'Email', 'Tipe Kamar', 'Unit', 'Check-In', 'Check-Out', 'Status', 'Total Tagihan', 'Dibayar (Paid)']);
            foreach ($report['rows'] as $row) {
                fputcsv($out, [
                    $csvSafe($row['booking_code']),
                    $csvSafe($row['customer_name']),
                    $csvSafe($row['customer_email']),
                    $csvSafe($row['room_type_name']),
                    $csvSafe($row['room_number']),
                    $csvSafe($row['check_in']),
                    $csvSafe($row['check_out']),
                    $csvSafe($row['status']),
                    $csvSafe($row['total_price']),
                    $csvSafe($row['paid_amount']),
                ]);
            }
            fclose($out);
            exit;
        }

        $roomTypes = $pdo->query('SELECT id, name FROM room_types ORDER BY name ASC')->fetchAll();
        render_view('admin/reports', [
            'pageTitle'   => 'Laporan & Statistik — Admin',
            'headerTitle' => 'Laporan & Statistik',
            'activeNav'   => 'admin-reports',
            'report'      => $report,
            'roomTypes'   => $roomTypes,
            'filters'     => [
                'date_from'    => $dateFrom,
                'date_to'      => $dateTo,
                'status'       => $status,
                'room_type_id' => $rtId,
            ],
        ], 'dashboard');
    }

    public static function settings(PDO $pdo): void
    {
        require_role('admin');
        render_view('admin/settings', [
            'pageTitle'   => 'Pengaturan Hotel — Admin',
            'headerTitle' => 'Pengaturan Hotel & Akun Admin',
            'activeNav'   => 'admin-settings',
        ], 'dashboard');
    }

    public static function settingsSubmit(PDO $pdo): void
    {
        $admin = require_role('admin');
        verify_csrf();
        $action = (string)($_POST['action'] ?? '');

        if ($action === 'update_hotel') {
            $name = trim((string)($_POST['hotel_name'] ?? 'MozaRela'));
            if ($name === '') {
                $name = 'MozaRela';
            }
            $upd = $pdo->prepare(
                'UPDATE hotel_settings SET
                    hotel_name = :hn, tagline = :tg, description = :ds, address = :ad,
                    phone = :ph, email = :em, whatsapp = :wa, check_in_time = :ci,
                    check_out_time = :co, cancellation_policy = :cp, updated_by = :uid
                 WHERE id = 1'
            );
            $upd->execute([
                ':hn'  => mb_substr($name, 0, 140),
                ':tg'  => trim((string)($_POST['tagline'] ?? '')) ?: null,
                ':ds'  => trim((string)($_POST['description'] ?? '')) ?: null,
                ':ad'  => trim((string)($_POST['address'] ?? '')) ?: null,
                ':ph'  => trim((string)($_POST['phone'] ?? '')) ?: null,
                ':em'  => trim((string)($_POST['email'] ?? '')) ?: null,
                ':wa'  => trim((string)($_POST['whatsapp'] ?? '')) ?: null,
                ':ci'  => trim((string)($_POST['check_in_time'] ?? '')) ?: null,
                ':co'  => trim((string)($_POST['check_out_time'] ?? '')) ?: null,
                ':cp'  => trim((string)($_POST['cancellation_policy'] ?? '')) ?: null,
                ':uid' => (int)$admin['id'],
            ]);
            flash('success', 'Pengaturan profil hotel berhasil disimpan.');
            redirect('/admin/settings');
        }

        if ($action === 'update_admin_account') {
            $name = trim((string)($_POST['full_name'] ?? ''));
            $phone = trim((string)($_POST['phone'] ?? ''));
            $newPw = (string)($_POST['new_password'] ?? '');

            if (mb_strlen($name) < 2) {
                flash('danger', 'Nama admin minimal 2 karakter.');
                redirect('/admin/settings');
            }
            if ($newPw !== '' && strlen($newPw) < 8) {
                flash('danger', 'Kata sandi baru minimal 8 karakter.');
                redirect('/admin/settings');
            }

            if ($newPw !== '') {
                $upd = $pdo->prepare('UPDATE users SET full_name = :n, phone = :p, password_hash = :h WHERE id = :id');
                $upd->execute([':n' => $name, ':p' => $phone ?: null, ':h' => password_hash($newPw, PASSWORD_DEFAULT), ':id' => (int)$admin['id']]);
            } else {
                $upd = $pdo->prepare('UPDATE users SET full_name = :n, phone = :p WHERE id = :id');
                $upd->execute([':n' => $name, ':p' => $phone ?: null, ':id' => (int)$admin['id']]);
            }
            flash('success', 'Akun administrator berhasil diperbarui.');
            redirect('/admin/settings');
        }

        redirect('/admin/settings');
    }
}
