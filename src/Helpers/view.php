<?php
declare(strict_types=1);

function app_config(?string $key = null, mixed $default = null): mixed
{
    static $cfg = null;
    if ($cfg === null) {
        $cfg = require dirname(__DIR__, 2) . '/config/app.php';
    }
    if ($key === null) {
        return $cfg;
    }
    return $cfg[$key] ?? $default;
}

function e(mixed $value): string
{
    return htmlspecialchars((string)($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function url(string $path = ''): string
{
    $base = rtrim((string)app_config('base_url', '/mozarela'), '/');
    $path = '/' . ltrim($path, '/');
    return $path === '/' ? $base . '/' : $base . $path;
}

function asset_url(string $path): string
{
    return url('assets/' . ltrim($path, '/'));
}

function format_rupiah(float|int|string $amount): string
{
    return 'Rp ' . number_format((float)$amount, 0, ',', '.');
}

function format_date_id(?string $date): string
{
    if (!$date) {
        return '-';
    }
    try {
        $dt = new DateTimeImmutable($date);
        $months = [
            1 => 'Jan', 2 => 'Feb', 3 => 'Mar', 4 => 'Apr',
            5 => 'Mei', 6 => 'Jun', 7 => 'Jul', 8 => 'Agu',
            9 => 'Sep', 10 => 'Okt', 11 => 'Nov', 12 => 'Des',
        ];
        return $dt->format('d') . ' ' . $months[(int)$dt->format('n')] . ' ' . $dt->format('Y');
    } catch (Throwable) {
        return e($date);
    }
}

function format_datetime_id(?string $datetime): string
{
    if (!$datetime) {
        return '-';
    }
    try {
        $dt = new DateTimeImmutable($datetime);
        return format_date_id($datetime) . ', ' . $dt->format('H:i');
    } catch (Throwable) {
        return e($datetime);
    }
}

function reservation_status_badge(string $status): string
{
    $map = [
        'pending'     => ['Menunggu Konfirmasi', 'badge-mr-warning'],
        'confirmed'   => ['Dikonfirmasi', 'badge-mr-info'],
        'checked_in'  => ['Check-In', 'badge-mr-success'],
        'checked_out' => ['Check-Out', 'badge-mr-navy'],
        'cancelled'   => ['Dibatalkan', 'badge-mr-muted'],
        'rejected'    => ['Ditolak', 'badge-mr-danger'],
        'expired'     => ['Kedaluwarsa', 'badge-mr-muted'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'badge-mr-muted'];
    return '<span class="badge-mr ' . $cls . '">' . e($label) . '</span>';
}

function payment_status_badge(string $status): string
{
    $map = [
        'unpaid'               => ['Belum Dibayar', 'badge-mr-muted'],
        'pending_verification' => ['Menunggu Verifikasi', 'badge-mr-warning'],
        'paid'                 => ['Lunas / Terverifikasi', 'badge-mr-success'],
        'rejected'             => ['Ditolak', 'badge-mr-danger'],
        'refunded'             => ['Dikembalikan', 'badge-mr-info'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'badge-mr-muted'];
    return '<span class="badge-mr ' . $cls . '">' . e($label) . '</span>';
}

function payment_method_label(string $method): string
{
    return match ($method) {
        'cash_at_hotel'           => 'Tunai di Hotel (Simulasi)',
        'bank_transfer_simulated' => 'Transfer Bank (Simulasi)',
        default                   => ucfirst($method),
    };
}

function room_status_badge(string $status): string
{
    $map = [
        'active'      => ['Aktif', 'badge-mr-success'],
        'maintenance' => ['Perawatan', 'badge-mr-warning'],
        'inactive'    => ['Nonaktif', 'badge-mr-muted'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'badge-mr-muted'];
    return '<span class="badge-mr ' . $cls . '">' . e($label) . '</span>';
}

function operational_status_badge(string $status): string
{
    $map = [
        'available'   => ['Tersedia (Siap Huni)', 'badge-mr-success'],
        'occupied'    => ['Terisi (Occupied)', 'badge-mr-navy'],
        'cleaning'    => ['Perlu Dibersihkan', 'badge-mr-warning'],
        'maintenance' => ['Perawatan / Rusak', 'badge-mr-danger'],
        'reserved'    => ['Dipesan (Reserved)', 'badge-mr-info'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'badge-mr-muted'];
    return '<span class="badge-mr ' . $cls . '">' . e($label) . '</span>';
}

function issue_status_badge(string $status): string
{
    $map = [
        'open'        => ['Terbuka', 'badge-mr-danger'],
        'in_progress' => ['Ditangani', 'badge-mr-warning'],
        'resolved'    => ['Selesai', 'badge-mr-success'],
    ];
    [$label, $cls] = $map[$status] ?? [ucfirst($status), 'badge-mr-muted'];
    return '<span class="badge-mr ' . $cls . '">' . e($label) . '</span>';
}

function bi_icon(string $key, string $extraClass = ''): string
{
    $map = [
        'house'           => 'bi-house-door',
        'bed-double'      => 'bi-door-open',
        'calendar'        => 'bi-calendar3',
        'users'           => 'bi-people',
        'credit-card'     => 'bi-credit-card',
        'bell'            => 'bi-bell',
        'user'            => 'bi-person-circle',
        'logout'          => 'bi-box-arrow-right',
        'search'          => 'bi-search',
        'filter'          => 'bi-funnel',
        'plus'            => 'bi-plus-lg',
        'pencil'          => 'bi-pencil-square',
        'trash'           => 'bi-trash3',
        'eye'             => 'bi-eye',
        'download'        => 'bi-download',
        'printer'         => 'bi-printer',
        'check-circle'    => 'bi-check-circle',
        'x-circle'        => 'bi-x-circle',
        'clipboard-check' => 'bi-clipboard-check',
        'chart'           => 'bi-bar-chart-line',
        'settings'        => 'bi-gear',
        'menu'            => 'bi-list',
        'close'           => 'bi-x-lg',
        'chevron-down'    => 'bi-chevron-down',
        'map-pin'         => 'bi-geo-alt',
        'phone'           => 'bi-telephone',
        'mail'            => 'bi-envelope',
        'image'           => 'bi-images',
        'refresh'         => 'bi-arrow-clockwise',
        'more-horizontal' => 'bi-three-dots',
        'calendar-check'  => 'bi-calendar-check',
        'calendar-x'      => 'bi-calendar-x',
        'wifi'            => 'bi-wifi',
        'snowflake'       => 'bi-snow',
        'tv'              => 'bi-tv',
        'droplet'         => 'bi-droplet',
        'coffee'          => 'bi-cup-hot',
        'building'        => 'bi-building',
        'car-front'       => 'bi-car-front',
        'people'          => 'bi-people',
        'shield'          => 'bi-shield-check',
        'sparkles'        => 'bi-stars',
    ];
    $cls = $map[$key] ?? ('bi-' . preg_replace('/[^a-z0-9\-]/', '', $key));
    return '<i class="bi ' . e($cls) . ($extraClass ? ' ' . e($extraClass) : '') . '" aria-hidden="true"></i>';
}

function get_hotel_settings(): array
{
    static $settings = null;
    if ($settings !== null) {
        return $settings;
    }
    try {
        $pdo = Database::getConnection();
        $row = $pdo->query('SELECT * FROM hotel_settings WHERE id = 1 LIMIT 1')->fetch();
        $settings = $row ?: [
            'hotel_name'          => 'MozaRela',
            'tagline'             => 'Stay Elegant, Feel at Home.',
            'description'         => null,
            'address'             => null,
            'phone'               => null,
            'email'               => null,
            'whatsapp'            => null,
            'check_in_time'       => null,
            'check_out_time'      => null,
            'cancellation_policy' => null,
        ];
    } catch (Throwable) {
        $settings = [
            'hotel_name' => 'MozaRela',
            'tagline'    => 'Stay Elegant, Feel at Home.',
        ];
    }
    return $settings;
}

function redirect(string $path): never
{
    header('Location: ' . url($path));
    exit;
}

function render_view(string $viewFile, array $data = [], string $layout = 'public'): void
{
    $settings = get_hotel_settings();
    $currentUser = current_user();
    extract($data, EXTR_SKIP);

    ob_start();
    $fullViewPath = dirname(__DIR__, 2) . '/views/' . ltrim($viewFile, '/') . '.php';
    if (!file_exists($fullViewPath)) {
        throw new RuntimeException('View tidak ditemukan: ' . $viewFile);
    }
    require $fullViewPath;
    $content = ob_get_clean();

    $layoutPath = dirname(__DIR__, 2) . '/views/layouts/' . $layout . '.php';
    require $layoutPath;
}

function room_image_url(?string $path): string
{
    if ($path && file_exists(dirname(__DIR__, 2) . '/' . ltrim($path, '/'))) {
        return url($path);
    }
    return asset_url('img/placeholders/room-placeholder.svg');
}

function hero_image_url(): string
{
    if (file_exists(dirname(__DIR__, 2) . '/assets/img/hero-lobby.jpg')) {
        return asset_url('img/hero-lobby.jpg');
    }
    return asset_url('img/placeholders/hotel-hero-placeholder.svg');
}
