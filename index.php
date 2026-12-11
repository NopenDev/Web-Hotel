<?php
declare(strict_types=1);

// Front Controller — MozaRela Hotel Reservation & Management System
date_default_timezone_set('Asia/Jakarta');

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/Helpers/view.php';
require_once __DIR__ . '/src/Helpers/seo.php';
require_once __DIR__ . '/src/Helpers/auth.php';
require_once __DIR__ . '/src/Helpers/upload.php';
require_once __DIR__ . '/src/Services/AvailabilityService.php';
require_once __DIR__ . '/src/Services/BookingService.php';
require_once __DIR__ . '/src/Services/PaymentService.php';
require_once __DIR__ . '/src/Services/ReportService.php';
require_once __DIR__ . '/src/Services/WorkerService.php';
require_once __DIR__ . '/src/Controllers/PublicController.php';
require_once __DIR__ . '/src/Controllers/CustomerController.php';
require_once __DIR__ . '/src/Controllers/WorkerController.php';
require_once __DIR__ . '/src/Controllers/AdminController.php';

start_secure_session();

// Basic security headers
header('X-Frame-Options: SAMEORIGIN');
header('X-Content-Type-Options: nosniff');
header('Referrer-Policy: strict-origin-when-cross-origin');

$method = strtoupper($_SERVER['REQUEST_METHOD'] ?? 'GET');
$uriPath = (string)parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH);
$baseUrl = rtrim((string)app_config('base_url', '/mozarela'), '/');

if ($baseUrl !== '' && str_starts_with($uriPath, $baseUrl)) {
    $route = substr($uriPath, strlen($baseUrl));
} else {
    $route = $uriPath;
}
$route = '/' . trim($route, '/');
if ($route === '/index.php') {
    $route = '/';
}

try {
    $pdo = Database::getConnection();

    // --- SEO SITEMAP ---
    if ($route === '/sitemap.xml' && $method === 'GET') {
        PublicController::sitemap($pdo);

    // --- PUBLIC & AUTH ROUTES (Screens 01-08) ---
    } elseif ($route === '/' && $method === 'GET') {
        PublicController::home($pdo);
    } elseif ($route === '/rooms' && $method === 'GET') {
        PublicController::rooms($pdo);
    } elseif (preg_match('#^/rooms/([a-zA-Z0-9\-_]+)$#', $route, $m) && $method === 'GET') {
        PublicController::roomDetail($pdo, $m[1]);
    } elseif ($route === '/about' && $method === 'GET') {
        PublicController::about();
    } elseif ($route === '/facilities' && $method === 'GET') {
        PublicController::facilities($pdo);
    } elseif ($route === '/contact' && $method === 'GET') {
        PublicController::contact();
    } elseif ($route === '/login' && $method === 'GET') {
        PublicController::loginForm();
    } elseif ($route === '/login' && $method === 'POST') {
        PublicController::loginSubmit($pdo);
    } elseif ($route === '/register' && $method === 'GET') {
        PublicController::registerForm();
    } elseif ($route === '/register' && $method === 'POST') {
        PublicController::registerSubmit($pdo);
    } elseif ($route === '/logout' && $method === 'POST') {
        PublicController::logoutSubmit();

    // --- CUSTOMER ROUTES (Screens 09-17) ---
    } elseif ($route === '/customer' && $method === 'GET') {
        CustomerController::dashboard($pdo);
    } elseif ($route === '/customer/search' && $method === 'GET') {
        CustomerController::search($pdo);
    } elseif ($route === '/customer/book' && $method === 'GET') {
        CustomerController::bookForm($pdo);
    } elseif ($route === '/customer/book' && $method === 'POST') {
        CustomerController::bookSubmit($pdo);
    } elseif (preg_match('#^/customer/booking/([A-Za-z0-9\-]+)/confirmation$#', $route, $m) && $method === 'GET') {
        CustomerController::confirmation($pdo, $m[1]);
    } elseif (preg_match('#^/customer/booking/([A-Za-z0-9\-]+)/payment$#', $route, $m) && $method === 'GET') {
        CustomerController::paymentForm($pdo, $m[1]);
    } elseif (preg_match('#^/customer/booking/([A-Za-z0-9\-]+)/payment$#', $route, $m) && $method === 'POST') {
        CustomerController::paymentSubmit($pdo, $m[1]);
    } elseif (preg_match('#^/customer/payments/(\d+)$#', $route, $m) && $method === 'GET') {
        CustomerController::paymentDetail($pdo, (int)$m[1]);
    } elseif ($route === '/customer/reservations' && $method === 'GET') {
        CustomerController::reservations($pdo);
    } elseif (preg_match('#^/customer/reservations/(\d+)$#', $route, $m) && $method === 'GET') {
        CustomerController::reservationDetail($pdo, (int)$m[1]);
    } elseif (preg_match('#^/customer/reservations/(\d+)/cancel$#', $route, $m) && $method === 'POST') {
        CustomerController::cancelReservation($pdo, (int)$m[1]);
    } elseif ($route === '/customer/profile' && $method === 'GET') {
        CustomerController::profileForm();
    } elseif ($route === '/customer/profile' && $method === 'POST') {
        CustomerController::profileSubmit($pdo);

    // --- WORKER / STAF HOTEL ROUTES ---
    } elseif ($route === '/worker' && $method === 'GET') {
        WorkerController::dashboard($pdo);
    } elseif ($route === '/worker/arrivals' && $method === 'GET') {
        WorkerController::arrivals($pdo);
    } elseif (preg_match('#^/worker/arrivals/(\d+)/check-in$#', $route, $m) && $method === 'POST') {
        WorkerController::processCheckIn($pdo, (int)$m[1]);
    } elseif ($route === '/worker/departures' && $method === 'GET') {
        WorkerController::departures($pdo);
    } elseif (preg_match('#^/worker/departures/(\d+)/check-out$#', $route, $m) && $method === 'POST') {
        WorkerController::processCheckOut($pdo, (int)$m[1]);
    } elseif ($route === '/worker/rooms' && $method === 'GET') {
        WorkerController::rooms($pdo);
    } elseif ($route === '/worker/rooms/status' && $method === 'POST') {
        WorkerController::updateRoomStatus($pdo);
    } elseif ($route === '/worker/issues' && $method === 'POST') {
        WorkerController::createIssue($pdo);
    } elseif ($route === '/worker/profile' && $method === 'GET') {
        WorkerController::profileForm();
    } elseif ($route === '/worker/profile' && $method === 'POST') {
        WorkerController::profileSubmit($pdo);

    // --- ADMIN ROUTES (Screens 18-29 + Workers) ---
    } elseif ($route === '/admin' && $method === 'GET') {
        AdminController::dashboard($pdo);
    } elseif ($route === '/admin/room-types' && $method === 'GET') {
        AdminController::roomTypes($pdo);
    } elseif ($route === '/admin/room-types' && $method === 'POST') {
        AdminController::roomTypesSubmit($pdo);
    } elseif ($route === '/admin/rooms' && $method === 'GET') {
        AdminController::rooms($pdo);
    } elseif ($route === '/admin/rooms' && $method === 'POST') {
        AdminController::roomsSubmit($pdo);
    } elseif ($route === '/admin/amenities' && $method === 'GET') {
        AdminController::amenities($pdo);
    } elseif ($route === '/admin/amenities' && $method === 'POST') {
        AdminController::amenitiesSubmit($pdo);
    } elseif ($route === '/admin/gallery' && $method === 'GET') {
        AdminController::gallery($pdo);
    } elseif ($route === '/admin/gallery' && $method === 'POST') {
        AdminController::gallerySubmit($pdo);
    } elseif ($route === '/admin/reservations' && $method === 'GET') {
        AdminController::reservations($pdo);
    } elseif (preg_match('#^/admin/reservations/(\d+)$#', $route, $m) && $method === 'GET') {
        AdminController::reservationDetail($pdo, (int)$m[1]);
    } elseif (preg_match('#^/admin/reservations/(\d+)/status$#', $route, $m) && $method === 'POST') {
        AdminController::reservationStatusSubmit($pdo, (int)$m[1]);
    } elseif ($route === '/admin/payments' && $method === 'GET') {
        AdminController::payments($pdo);
    } elseif ($route === '/admin/payments' && $method === 'POST') {
        AdminController::paymentsSubmit($pdo);
    } elseif ($route === '/admin/customers' && $method === 'GET') {
        AdminController::customers($pdo);
    } elseif ($route === '/admin/customers' && $method === 'POST') {
        AdminController::customersSubmit($pdo);
    } elseif ($route === '/admin/workers' && $method === 'GET') {
        AdminController::workers($pdo);
    } elseif ($route === '/admin/workers' && $method === 'POST') {
        AdminController::workersSubmit($pdo);
    } elseif ($route === '/admin/users' && $method === 'GET') {
        AdminController::users($pdo);
    } elseif ($route === '/admin/users' && $method === 'POST') {
        AdminController::usersSubmit($pdo);
    } elseif ($route === '/admin/reports' && $method === 'GET') {
        AdminController::reports($pdo);
    } elseif ($route === '/admin/settings' && $method === 'GET') {
        AdminController::settings($pdo);
    } elseif ($route === '/admin/settings' && $method === 'POST') {
        AdminController::settingsSubmit($pdo);

    } else {
        http_response_code(404);
        render_view('public/error_404', ['pageTitle' => '404 — Halaman Tidak Ditemukan'], 'public');
    }
} catch (Throwable $e) {
    error_log('[MozaRela] ' . $e->getMessage());
    http_response_code(500);
    echo '<!doctype html><html lang="id"><head><meta charset="utf-8"><title>Kesalahan Sistem</title></head><body style="font-family:sans-serif;padding:2rem;">';
    echo '<h1>Terjadi Kesalahan Sistem</h1><p>Permintaan tidak dapat diproses saat ini. Periksa konfigurasi database atau coba lagi nanti.</p>';
    echo '</body></html>';
}
