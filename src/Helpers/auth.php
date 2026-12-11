<?php
declare(strict_types=1);

function start_secure_session(): void
{
    if (session_status() === PHP_SESSION_ACTIVE) {
        return;
    }

    $isHttps = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off');
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => (string)app_config('base_url', '/mozarela'),
        'domain'   => '',
        'secure'   => $isHttps,
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_name('MOZARELA_SESS');
    session_start();
}

function csrf_token(): string
{
    start_secure_session();
    if (empty($_SESSION['_csrf_token'])) {
        $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['_csrf_token'];
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): void
{
    start_secure_session();
    $submitted = (string)($_POST['_csrf'] ?? $_SERVER['HTTP_X_CSRF_TOKEN'] ?? '');
    $expected = (string)($_SESSION['_csrf_token'] ?? '');
    if ($expected === '' || !hash_equals($expected, $submitted)) {
        http_response_code(403);
        flash('danger', 'Permintaan ditolak karena token keamanan (CSRF) tidak valid. Silakan muat ulang halaman.');
        render_view('public/error_403', [
            'pageTitle' => '403 — Token Keamanan Tidak Valid',
        ], 'public');
        exit;
    }
}

function flash(string $type, string $message): void
{
    start_secure_session();
    $_SESSION['_flashes'][] = ['type' => $type, 'message' => $message];
}

function pull_flashes(): array
{
    start_secure_session();
    $flashes = $_SESSION['_flashes'] ?? [];
    unset($_SESSION['_flashes']);
    return $flashes;
}

function login_user(array $user): void
{
    start_secure_session();
    session_regenerate_id(true);
    $_SESSION['user_id'] = (int)$user['id'];
    $_SESSION['user_role'] = (string)$user['role'];
    $_SESSION['_csrf_token'] = bin2hex(random_bytes(32));

    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('UPDATE users SET last_login_at = NOW() WHERE id = :id');
    $stmt->execute([':id' => (int)$user['id']]);
}

function logout_user(): void
{
    start_secure_session();
    $_SESSION = [];
    if (ini_get('session.use_cookies')) {
        $p = session_get_cookie_params();
        setcookie(session_name(), '', time() - 42000, $p['path'], $p['domain'], $p['secure'], $p['httponly']);
    }
    session_destroy();
}

function current_user(): ?array
{
    start_secure_session();
    static $cached = false;
    if ($cached !== false) {
        return $cached;
    }

    $uid = (int)($_SESSION['user_id'] ?? 0);
    if ($uid <= 0) {
        $cached = null;
        return null;
    }

    $pdo = Database::getConnection();
    $stmt = $pdo->prepare('SELECT id, full_name, email, phone, role, account_status, last_login_at, created_at FROM users WHERE id = :id LIMIT 1');
    $stmt->execute([':id' => $uid]);
    $user = $stmt->fetch();

    if (!$user || $user['account_status'] !== 'active') {
        logout_user();
        $cached = null;
        return null;
    }

    $cached = $user;
    return $cached;
}

function require_login(): array
{
    $user = current_user();
    if (!$user) {
        flash('warning', 'Silakan masuk terlebih dahulu untuk melanjutkan.');
        $_SESSION['_intended_url'] = $_SERVER['REQUEST_URI'] ?? url('/');
        redirect('/login');
    }
    return $user;
}

function role_dashboard_path(string $role): string
{
    return match ($role) {
        'admin'    => '/admin',
        'worker'   => '/worker',
        'customer' => '/customer',
        default    => '/',
    };
}

function role_label(string $role): string
{
    return match ($role) {
        'admin'    => 'Admin',
        'worker'   => 'Worker / Staf Hotel',
        'customer' => 'Customer / Pelanggan',
        default    => 'Pengunjung',
    };
}

function require_role(string $role): array
{
    return require_roles([$role]);
}

function require_roles(array $allowedRoles): array
{
    $user = require_login();
    if (!in_array($user['role'], $allowedRoles, true)) {
        http_response_code(403);
        render_view('public/error_403', [
            'pageTitle' => 'Akses Ditolak — MozaRela',
        ], 'public');
        exit;
    }
    return $user;
}
