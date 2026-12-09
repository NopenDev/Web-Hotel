<?php
declare(strict_types=1);

class PublicController
{
    public static function sitemap(PDO $pdo): void
    {
        header('Content-Type: application/xml; charset=utf-8');
        $today = date('Y-m-d');
        $staticUrls = [
            ['loc' => absolute_url('/'), 'priority' => '1.0', 'changefreq' => 'daily'],
            ['loc' => absolute_url('/rooms'), 'priority' => '0.9', 'changefreq' => 'daily'],
            ['loc' => absolute_url('/facilities'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => absolute_url('/about'), 'priority' => '0.7', 'changefreq' => 'monthly'],
            ['loc' => absolute_url('/contact'), 'priority' => '0.7', 'changefreq' => 'monthly'],
        ];
        $rooms = $pdo->query("SELECT slug, updated_at FROM room_types WHERE status = 'active' ORDER BY id ASC")->fetchAll();

        echo '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        echo '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($staticUrls as $u) {
            echo "  <url>\n";
            echo '    <loc>' . e($u['loc']) . "</loc>\n";
            echo "    <lastmod>{$today}</lastmod>\n";
            echo "    <changefreq>{$u['changefreq']}</changefreq>\n";
            echo "    <priority>{$u['priority']}</priority>\n";
            echo "  </url>\n";
        }
        foreach ($rooms as $r) {
            $lastmod = !empty($r['updated_at']) ? substr((string)$r['updated_at'], 0, 10) : $today;
            echo "  <url>\n";
            echo '    <loc>' . e(absolute_url('/rooms/' . urlencode((string)$r['slug']))) . "</loc>\n";
            echo "    <lastmod>{$lastmod}</lastmod>\n";
            echo "    <changefreq>weekly</changefreq>\n";
            echo "    <priority>0.8</priority>\n";
            echo "  </url>\n";
        }
        echo "</urlset>\n";
        exit;
    }

    public static function home(PDO $pdo): void
    {
        $settings = get_hotel_settings();
        $featuredRooms = AvailabilityService::searchRoomTypes($pdo);
        $featuredRooms = array_slice($featuredRooms, 0, 3);
        $facilities = $pdo->query("SELECT * FROM hotel_facilities WHERE status = 'active' ORDER BY display_order ASC, id ASC LIMIT 6")->fetchAll();

        render_view('public/home', [
            'pageTitle'          => $settings['hotel_name'] . ' — Hotel Butik & Reservasi Kamar Langsung',
            'metaDescription'    => $settings['description'] ?: 'Pesan kamar hotel butik MozaRela secara langsung. Cek ketersediaan real-time, tarif transparan terkunci, dan suasana menginap warm minimalist.',
            'canonicalPath'      => '/',
            'jsonLdBlocks'       => [
                build_hotel_json_ld($settings, $facilities),
                build_faq_json_ld($settings),
            ],
            'activeNav'          => 'home',
            'hideContainerFlash' => true,
            'featuredRooms'      => $featuredRooms,
            'facilities'         => $facilities,
        ], 'public');
    }

    public static function rooms(PDO $pdo): void
    {
        $checkIn = trim((string)($_GET['check_in'] ?? ''));
        $checkOut = trim((string)($_GET['check_out'] ?? ''));
        $guests = max(1, (int)($_GET['guests'] ?? 1));
        $maxPriceRaw = trim((string)($_GET['max_price'] ?? ''));
        $maxPrice = ($maxPriceRaw !== '' && is_numeric($maxPriceRaw)) ? (float)$maxPriceRaw : null;
        $q = trim((string)($_GET['q'] ?? ''));

        $dateErrors = [];
        $roomTypes = [];
        if ($checkIn !== '' || $checkOut !== '') {
            $val = AvailabilityService::validateDatesAndGuests($checkIn, $checkOut, $guests);
            if (!$val['valid']) {
                $dateErrors = $val['errors'];
            } else {
                $roomTypes = AvailabilityService::searchRoomTypes($pdo, $checkIn, $checkOut, $guests, $maxPrice, $q);
            }
        } else {
            $roomTypes = AvailabilityService::searchRoomTypes($pdo, null, null, $guests, $maxPrice, $q);
        }

        render_view('public/rooms', [
            'pageTitle'       => 'Katalog Kamar & Ketersediaan — ' . get_hotel_settings()['hotel_name'],
            'metaDescription' => 'Jelajahi pilihan tipe kamar hotel MozaRela lengkap dengan tarif per malam, kapasitas tamu, fasilitas kamar, dan cek ketersediaan real-time.',
            'canonicalPath'   => '/rooms',
            'activeNav'       => 'rooms',
            'roomTypes'       => $roomTypes,
            'dateErrors'      => $dateErrors,
            'filters'         => [
                'check_in'  => $checkIn,
                'check_out' => $checkOut,
                'guests'    => $guests,
                'max_price' => $maxPriceRaw,
                'q'         => $q,
            ],
        ], 'public');
    }

    public static function roomDetail(PDO $pdo, string $slug): void
    {
        $stmt = $pdo->prepare("SELECT * FROM room_types WHERE slug = :slug AND status = 'active' LIMIT 1");
        $stmt->execute([':slug' => $slug]);
        $roomType = $stmt->fetch();

        if (!$roomType) {
            http_response_code(404);
            render_view('public/error_404', ['pageTitle' => 'Kamar Tidak Ditemukan'], 'public');
            return;
        }

        $imgStmt = $pdo->prepare('SELECT * FROM room_images WHERE room_type_id = :id ORDER BY is_primary DESC, sort_order ASC, id ASC');
        $imgStmt->execute([':id' => (int)$roomType['id']]);
        $images = $imgStmt->fetchAll();

        $amStmt = $pdo->prepare(
            'SELECT a.* FROM amenities a
             JOIN room_type_amenities rta ON rta.amenity_id = a.id
             WHERE rta.room_type_id = :id ORDER BY a.name ASC'
        );
        $amStmt->execute([':id' => (int)$roomType['id']]);
        $amenities = $amStmt->fetchAll();

        $checkIn = trim((string)($_GET['check_in'] ?? ''));
        $checkOut = trim((string)($_GET['check_out'] ?? ''));
        $guests = max(1, (int)($_GET['guests'] ?? 1));
        $availableUnits = null;
        if ($checkIn !== '' && $checkOut !== '') {
            $val = AvailabilityService::validateDatesAndGuests($checkIn, $checkOut, $guests);
            if ($val['valid']) {
                $availableUnits = AvailabilityService::countAvailableUnits($pdo, (int)$roomType['id'], $checkIn, $checkOut);
            }
        }

        $settings = get_hotel_settings();
        $primaryImgPath = $images[0]['image_path'] ?? null;
        render_view('public/room_detail', [
            'pageTitle'       => $roomType['name'] . ' — ' . $settings['hotel_name'],
            'metaDescription' => $roomType['description'] ?: ('Pesan ' . $roomType['name'] . ' di ' . $settings['hotel_name'] . ' untuk maks. ' . (int)$roomType['max_guests'] . ' tamu mulai ' . format_rupiah($roomType['base_price']) . '/malam.'),
            'canonicalPath'   => '/rooms/' . urlencode((string)$roomType['slug']),
            'ogImage'         => $primaryImgPath ? absolute_url('/' . ltrim($primaryImgPath, '/')) : absolute_url('/assets/img/placeholders/room-placeholder.svg'),
            'jsonLdBlocks'    => build_room_json_ld($roomType, $amenities, $primaryImgPath, $settings),
            'activeNav'       => 'rooms',
            'roomType'        => $roomType,
            'images'          => $images,
            'amenities'       => $amenities,
            'availableUnits'  => $availableUnits,
            'filters'         => [
                'check_in'  => $checkIn,
                'check_out' => $checkOut,
                'guests'    => $guests,
            ],
        ], 'public');
    }

    public static function about(): void
    {
        $settings = get_hotel_settings();
        render_view('public/about', [
            'pageTitle'       => 'Tentang Kami — ' . $settings['hotel_name'],
            'metaDescription' => 'Kenali cerita, filosofi pelayanan, jam check-in/check-out, dan kebijakan reservasi di ' . $settings['hotel_name'] . '.',
            'canonicalPath'   => '/about',
            'jsonLdBlocks'    => [build_hotel_json_ld($settings), build_faq_json_ld($settings)],
            'activeNav'       => 'about',
        ], 'public');
    }

    public static function facilities(PDO $pdo): void
    {
        $settings = get_hotel_settings();
        $facilities = $pdo->query("SELECT * FROM hotel_facilities WHERE status = 'active' ORDER BY display_order ASC, id ASC")->fetchAll();
        render_view('public/facilities', [
            'pageTitle'       => 'Fasilitas Hotel — ' . $settings['hotel_name'],
            'metaDescription' => 'Lihat seluruh fasilitas umum hotel ' . $settings['hotel_name'] . ' untuk menunjang kenyamanan menginap Anda.',
            'canonicalPath'   => '/facilities',
            'jsonLdBlocks'    => [build_hotel_json_ld($settings, $facilities)],
            'activeNav'       => 'facilities',
            'facilities'      => $facilities,
        ], 'public');
    }

    public static function contact(): void
    {
        $settings = get_hotel_settings();
        render_view('public/contact', [
            'pageTitle'       => 'Lokasi & Kontak — ' . $settings['hotel_name'],
            'metaDescription' => 'Informasi lokasi dan saluran kontak resmi ' . $settings['hotel_name'] . '.',
            'canonicalPath'   => '/contact',
            'jsonLdBlocks'    => [build_hotel_json_ld($settings)],
            'activeNav'       => 'contact',
        ], 'public');
    }

    public static function loginForm(): void
    {
        if ($u = current_user()) {
            redirect($u['role'] === 'admin' ? '/admin' : '/customer');
        }
        render_view('public/login', [
            'pageTitle'  => 'Masuk — ' . get_hotel_settings()['hotel_name'],
            'metaRobots' => 'noindex, nofollow',
            'old'        => [],
        ], 'public');
    }

    public static function loginSubmit(PDO $pdo): void
    {
        verify_csrf();
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $password = (string)($_POST['password'] ?? '');

        if ($email === '' || $password === '') {
            $errField = $email === '' ? 'email' : 'password';
            flash('danger', 'Email dan kata sandi wajib diisi.');
            render_view('public/login', [
                'pageTitle'  => 'Masuk — ' . get_hotel_settings()['hotel_name'],
                'metaRobots' => 'noindex, nofollow',
                'old'        => ['email' => $email],
                'errorField' => $errField,
            ], 'public');
            return;
        }

        $stmt = $pdo->prepare('SELECT * FROM users WHERE email = :email LIMIT 1');
        $stmt->execute([':email' => $email]);
        $user = $stmt->fetch();

        if (!$user) {
            flash('danger', 'Email atau kata sandi tidak valid.');
            render_view('public/login', [
                'pageTitle'  => 'Masuk — ' . get_hotel_settings()['hotel_name'],
                'metaRobots' => 'noindex, nofollow',
                'old'        => ['email' => $email],
                'errorField' => 'email',
            ], 'public');
            return;
        }

        if (!password_verify($password, (string)$user['password_hash'])) {
            flash('danger', 'Kata sandi yang Anda masukkan tidak valid (salah). Email tetap tersimpan—silakan periksa dengan ikon mata dan ketik ulang kata sandi saja.');
            render_view('public/login', [
                'pageTitle'  => 'Masuk — ' . get_hotel_settings()['hotel_name'],
                'metaRobots' => 'noindex, nofollow',
                'old'        => ['email' => $email],
                'errorField' => 'password',
            ], 'public');
            return;
        }

        if ($user['account_status'] !== 'active') {
            flash('danger', 'Akun Anda sedang dinonaktifkan. Hubungi administrator hotel.');
            render_view('public/login', [
                'pageTitle'  => 'Masuk — ' . get_hotel_settings()['hotel_name'],
                'metaRobots' => 'noindex, nofollow',
                'old'        => ['email' => $email],
            ], 'public');
            return;
        }

        login_user($user);
        flash('success', 'Selamat datang kembali, ' . $user['full_name'] . '.');

        $intended = $_SESSION['_intended_url'] ?? '';
        unset($_SESSION['_intended_url']);
        if ($intended !== '' && str_starts_with($intended, (string)app_config('base_url', '/mozarela'))) {
            header('Location: ' . $intended);
            exit;
        }
        redirect($user['role'] === 'admin' ? '/admin' : '/customer');
    }

    public static function registerForm(): void
    {
        if ($u = current_user()) {
            redirect($u['role'] === 'admin' ? '/admin' : '/customer');
        }
        render_view('public/register', [
            'pageTitle'  => 'Registrasi Pelanggan — ' . get_hotel_settings()['hotel_name'],
            'metaRobots' => 'noindex, nofollow',
            'old'        => [],
            'errors'     => [],
        ], 'public');
    }

    public static function registerSubmit(PDO $pdo): void
    {
        verify_csrf();
        $fullName = trim((string)($_POST['full_name'] ?? ''));
        $email = strtolower(trim((string)($_POST['email'] ?? '')));
        $phone = trim((string)($_POST['phone'] ?? ''));
        $password = (string)($_POST['password'] ?? '');
        $confirm = (string)($_POST['password_confirm'] ?? '');

        $errors = [];
        if ($fullName === '' || mb_strlen($fullName) < 2) {
            $errors[] = 'Nama lengkap minimal 2 karakter.';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Format alamat email tidak valid.';
        }
        if (strlen($password) < 8) {
            $errors[] = 'Kata sandi minimal 8 karakter.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Konfirmasi kata sandi tidak cocok.';
        }

        if (empty($errors)) {
            $dup = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
            $dup->execute([':email' => $email]);
            if ($dup->fetch()) {
                $errors[] = 'Alamat email sudah terdaftar. Silakan masuk atau gunakan email lain.';
            }
        }

        if (!empty($errors)) {
            render_view('public/register', [
                'pageTitle' => 'Registrasi Pelanggan',
                'errors'    => $errors,
                'old'       => ['full_name' => $fullName, 'email' => $email, 'phone' => $phone],
            ], 'public');
            return;
        }

        // Role is ALWAYS hardcoded to 'customer' on public registration (ignores any tampered POST role)
        $ins = $pdo->prepare(
            "INSERT INTO users (full_name, email, phone, password_hash, role, account_status)
             VALUES (:name, :email, :phone, :hash, 'customer', 'active')"
        );
        $ins->execute([
            ':name'  => mb_substr($fullName, 0, 120),
            ':email' => mb_substr($email, 0, 191),
            ':phone' => $phone !== '' ? mb_substr($phone, 0, 32) : null,
            ':hash'  => password_hash($password, PASSWORD_DEFAULT),
        ]);

        flash('success', 'Registrasi berhasil! Silakan masuk menggunakan akun yang baru dibuat.');
        redirect('/login');
    }

    public static function logoutSubmit(): void
    {
        verify_csrf();
        logout_user();
        flash('info', 'Anda telah keluar dari sesi.');
        redirect('/');
    }
}
