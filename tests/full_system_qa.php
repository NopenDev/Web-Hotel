<?php
declare(strict_types=1);

/**
 * MozaRela Full System QA Automation Suite (Re-runnable CLI)
 * Usage: php tests/full_system_qa.php --admin-email=<email> --admin-pass=<password> [--base-url=http://localhost/mozarela] [--json-out=path.json]
 * Catatan: Jalankan hanya pada database pengujian/lokal, bukan produksi.
 */
if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('CLI only.');
}

date_default_timezone_set('Asia/Jakarta');
$root = dirname(__DIR__);

require_once $root . '/src/Database.php';
require_once $root . '/src/Helpers/view.php';
require_once $root . '/src/Helpers/upload.php';
require_once $root . '/src/Services/AvailabilityService.php';
require_once $root . '/src/Services/BookingService.php';
require_once $root . '/src/Services/PaymentService.php';
require_once $root . '/src/Services/ReportService.php';
require_once $root . '/src/Services/WorkerService.php';

$opts = getopt('', ['base-url::', 'admin-email:', 'admin-pass:', 'json-out::']);
$base = rtrim((string)($opts['base-url'] ?? 'http://localhost/mozarela'), '/');
$adminEmail = trim((string)($opts['admin-email'] ?? ''));
$adminPass = (string)($opts['admin-pass'] ?? '');
$jsonOut = (string)($opts['json-out'] ?? '');

if ($adminEmail === '' || $adminPass === '') {
    fwrite(STDERR, "ERROR: --admin-email dan --admin-pass wajib diberikan secara eksplisit (tidak ada kredensial default tertanam).\n");
    fwrite(STDERR, "Contoh: php tests/full_system_qa.php --admin-email=admin@example.com --admin-pass=YourPassword\n");
    exit(2);
}

$pdo = Database::getConnection();
$results = [];

function tc(string $id, string $module, string $scenario, bool $ok, string $actual): void
{
    global $results;
    $status = $ok ? 'PASS' : 'FAIL';
    $results[] = [
        'id'       => $id,
        'module'   => $module,
        'scenario' => $scenario,
        'status'   => $status,
        'actual'   => $actual,
    ];
    echo sprintf("[%s] %-6s | %-18s | %s -> %s\n", $status, $id, $module, $scenario, $actual);
}

function http_call(string $url, string $method = 'GET', array $post = [], ?string $cookie = null, bool $follow = true, bool $multipart = false): array
{
    $ch = curl_init($url);
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_HEADER, true);
    curl_setopt($ch, CURLOPT_FOLLOWLOCATION, $follow);
    if ($cookie) {
        curl_setopt($ch, CURLOPT_COOKIEJAR, $cookie);
        curl_setopt($ch, CURLOPT_COOKIEFILE, $cookie);
    }
    if ($method === 'POST') {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, $multipart ? $post : http_build_query($post));
    }
    $raw = curl_exec($ch);
    $code = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    $hdrSize = (int)curl_getinfo($ch, CURLINFO_HEADER_SIZE);
    $effUrl = (string)curl_getinfo($ch, CURLINFO_EFFECTIVE_URL);
    curl_close($ch);
    return [
        'code'    => $code,
        'headers' => substr((string)$raw, 0, $hdrSize),
        'body'    => substr((string)$raw, $hdrSize),
        'url'     => $effUrl,
    ];
}

function get_csrf(string $html): string
{
    return preg_match('/name="_csrf"\s+value="([a-f0-9]+)"/', $html, $m) ? $m[1] : '';
}

$cA = sys_get_temp_dir() . '/mzr_qa_a.cookie';
$cB = sys_get_temp_dir() . '/mzr_qa_b.cookie';
$cAdm = sys_get_temp_dir() . '/mzr_qa_adm.cookie';
@unlink($cA); @unlink($cB); @unlink($cAdm);

$cleanupUserIds = [];
$cleanupResIds = [];
$cleanupRoomIds = [];
$cleanupRtIds = [];
$cleanupAmIds = [];
$cleanupFacIds = [];
$cleanupIssueIds = [];
$cWk = sys_get_temp_dir() . '/mzr_qa_wk.cookie';
@unlink($cWk);
$uW = null;
$wkRoomId = 0;

// Snapshot nilai awal untuk jaminan pemulihan pada blok finally
$origRt3Price = (float)$pdo->query('SELECT base_price FROM room_types WHERE id = 3')->fetchColumn();
$origRoom301 = $pdo->query("SELECT id, status, operational_status FROM rooms WHERE room_number = '301' LIMIT 1")->fetch();

try {

// ============================================================
// 1. PUBLIC PAGES, SEO & ACCESS CONTROL ON INTERNAL DIRS
// ============================================================
$pubPages = [
    'TC-001' => ['/', 'Beranda publik HTTP 200'],
    'TC-002' => ['/rooms', 'Katalog kamar publik HTTP 200'],
    'TC-003' => ['/rooms/deluxe-room', 'Detail kamar publik HTTP 200'],
    'TC-004' => ['/facilities', 'Halaman fasilitas publik HTTP 200'],
    'TC-005' => ['/about', 'Halaman tentang kami HTTP 200'],
    'TC-006' => ['/contact', 'Halaman kontak publik HTTP 200'],
    'TC-007' => ['/login', 'Halaman login HTTP 200'],
    'TC-008' => ['/register', 'Halaman registrasi HTTP 200'],
    'TC-009' => ['/robots.txt', 'File robots.txt HTTP 200'],
    'TC-010' => ['/sitemap.xml', 'Dynamic sitemap.xml HTTP 200'],
];
foreach ($pubPages as $id => [$path, $desc]) {
    $r = http_call($base . $path);
    $clean = !str_contains($r['body'], 'Fatal error') && !str_contains($r['body'], 'Warning:');
    tc($id, 'Public', $desc, $r['code'] === 200 && $clean, "HTTP {$r['code']}, clean=" . ($clean ? 'YES' : 'NO'));
}

// TC-011: Non-existent route returns 404
$r404 = http_call($base . '/halaman-tidak-ada-xyz', 'GET', [], null, false);
tc('TC-011', 'Routing', 'Rute tidak dikenal mengembalikan 404', $r404['code'] === 404, "HTTP {$r404['code']}");

// TC-012: Internal directories blocked by .htaccess
$blockedDirs = ['/config/app.php', '/src/Database.php', '/database/schema.sql', '/views/layouts/public.php'];
$allBlocked = true;
$blockInfo = [];
foreach ($blockedDirs as $bp) {
    $rb = http_call($base . $bp, 'GET', [], null, false);
    $blockInfo[] = "$bp={$rb['code']}";
    if ($rb['code'] !== 403) $allBlocked = false;
}
tc('TC-012', 'Security', 'Akses langsung direktori internal diblokir (.htaccess)', $allBlocked, implode(', ', $blockInfo));

// TC-013: All local static assets exist on disk
$requiredAssets = [
    'assets/vendor/bootstrap/css/bootstrap.min.css',
    'assets/vendor/bootstrap/js/bootstrap.bundle.min.js',
    'assets/vendor/bootstrap-icons/font/bootstrap-icons.min.css',
    'assets/css/tokens.css', 'assets/css/app.css', 'assets/css/print.css', 'assets/js/app.js',
    'assets/img/hero-lobby.jpg', 'assets/img/uploads/room_deluxe_primary.jpg',
    'assets/img/uploads/room_executive_primary.jpg', 'assets/img/uploads/room_family_suite_primary.jpg',
    'assets/img/uploads/room_detail_bed.jpg', 'assets/img/uploads/room_detail_bath.jpg',
    'assets/img/uploads/fac_pool.jpg', 'assets/img/uploads/fac_resto.jpg',
    'assets/img/uploads/fac_lounge.jpg', 'assets/img/uploads/fac_meeting.jpg',
    'assets/img/uploads/fac_parking.jpg', 'assets/img/uploads/fac_reception.jpg',
];
$missingAssets = array_filter($requiredAssets, fn($a) => !is_file($root . '/' . $a));
tc('TC-013', 'Assets', 'Seluruh aset lokal (CSS, JS, Vendor, 12 Foto) tersedia', empty($missingAssets), empty($missingAssets) ? '19/19 file ada' : 'Hilang: ' . implode(',', $missingAssets));

// ============================================================
// 2. AVAILABILITY SEARCH & VALIDATION
// ============================================================
$d1 = date('Y-m-d', strtotime('+60 days'));
$d2 = date('Y-m-d', strtotime('+62 days'));
$d3 = date('Y-m-d', strtotime('+64 days'));
$past = date('Y-m-d', strtotime('-3 days'));

$rS = http_call("$base/rooms?check_in=$d1&check_out=$d2&guests=2");
tc('TC-014', 'Search', 'Pencarian tanggal valid menampilkan kamar', $rS['code'] === 200 && str_contains($rS['body'], 'Deluxe Room'), 'Deluxe Room tampil');

$rPast = http_call("$base/rooms?check_in=$past&check_out=$d1&guests=1");
tc('TC-015', 'Validation', 'Check-in masa lalu ditolak', str_contains($rPast['body'], 'masa lalu'), 'Pesan error masa lalu tampil');

$rInv = http_call("$base/rooms?check_in=$d2&check_out=$d1&guests=1");
tc('TC-016', 'Validation', 'Check-out <= check-in ditolak', str_contains($rInv['body'], 'sesudah tanggal check-in'), 'Pesan error check-out tampil');

$rOver = http_call("$base/rooms?check_in=$d1&check_out=$d2&guests=12");
tc('TC-017', 'Validation', 'Tamu melebihi kapasitas menampilkan empty state', str_contains($rOver['body'], 'Tidak Ada Tipe Kamar'), 'Empty state tampil');

// ============================================================
// 3. AUTHENTICATION, REGISTRATION & SECURITY
// ============================================================
$rPriv = http_call("$base/customer", 'GET', [], null, false);
tc('TC-018', 'Auth', 'Publik akses /customer diarahkan ke /login', $rPriv['code'] === 302 && str_contains($rPriv['headers'], '/login'), "HTTP {$rPriv['code']}");

// Invalid registration (empty / invalid email / mismatch password)
$regGet = http_call("$base/register", 'GET', [], $cA);
$rBadReg = http_call("$base/register", 'POST', [
    '_csrf' => get_csrf($regGet['body']),
    'full_name' => 'A',
    'email' => 'bukan-email',
    'password' => '123',
    'password_confirm' => '456',
], $cA);
tc('TC-019', 'Validation', 'Registrasi input invalid ditolak server', str_contains($rBadReg['body'], 'minimal 2 karakter') && str_contains($rBadReg['body'], 'email tidak valid'), 'Seluruh pesan validasi tampil');

// Valid registration + role=admin tamper attempt
$emailA = 'qa_cust_a_' . time() . '@test.local';
$regGet2 = http_call("$base/register", 'GET', [], $cA);
http_call("$base/register", 'POST', [
    '_csrf' => get_csrf($regGet2['body']),
    'full_name' => 'QA Customer A',
    'email' => $emailA,
    'phone' => '08120001111',
    'password' => 'QaPassword123!',
    'password_confirm' => 'QaPassword123!',
    'role' => 'admin',
], $cA);
$stA = $pdo->prepare('SELECT * FROM users WHERE email = :e');
$stA->execute([':e' => $emailA]);
$uA = $stA->fetch();
if ($uA) $cleanupUserIds[] = (int)$uA['id'];
tc('TC-020', 'Register', 'Registrasi valid + tolak privilege escalation role=admin', (bool)$uA && $uA['role'] === 'customer', $uA ? "ID {$uA['id']}, role={$uA['role']}" : 'Gagal');

// Duplicate email
$regGet3 = http_call("$base/register", 'GET', [], $cA);
$rDupE = http_call("$base/register", 'POST', [
    '_csrf' => get_csrf($regGet3['body']),
    'full_name' => 'Dup',
    'email' => $emailA,
    'password' => 'QaPassword123!',
    'password_confirm' => 'QaPassword123!',
], $cA);
tc('TC-021', 'Register', 'Email duplikat ditolak', str_contains($rDupE['body'], 'sudah terdaftar'), 'Validasi unique berjalan');

// CSRF invalid -> 403
$rCsrf = http_call("$base/login", 'POST', ['_csrf' => 'badtoken', 'email' => $emailA, 'password' => 'QaPassword123!'], $cA, false);
tc('TC-022', 'Security', 'POST dengan CSRF invalid ditolak HTTP 403', $rCsrf['code'] === 403, "HTTP {$rCsrf['code']}");

// Wrong password preserves email & mentions password
$lp1 = http_call("$base/login", 'GET', [], $cA);
$rWp = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lp1['body']), 'email' => $emailA, 'password' => 'Salah123!'], $cA);
tc('TC-023', 'Auth', 'Password salah ditolak & email tetap tersimpan', str_contains($rWp['body'], 'tidak valid') && str_contains($rWp['body'], $emailA), 'Pesan sandi salah & email preserved');

// Unknown email & SQLi
$lp2 = http_call("$base/login", 'GET', [], $cA);
$rSqli = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lp2['body']), 'email' => "' OR 1=1 --", 'password' => "' OR 1=1 --"], $cA);
tc('TC-024', 'Security', 'SQL Injection pada login gagal bypass', str_contains($rSqli['body'], 'tidak valid') && str_contains($rSqli['url'], '/login'), "Tetap di {$rSqli['url']}");

// Inactive account blocked
$pdo->prepare("UPDATE users SET account_status = 'inactive' WHERE id = :id")->execute([':id' => $uA['id']]);
$lpIn = http_call("$base/login", 'GET', [], $cA);
$rIn = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lpIn['body']), 'email' => $emailA, 'password' => 'QaPassword123!'], $cA);
tc('TC-025', 'Auth', 'Akun inactive ditolak saat login', str_contains($rIn['body'], 'dinonaktifkan'), 'Login ditolak');
$pdo->prepare("UPDATE users SET account_status = 'active' WHERE id = :id")->execute([':id' => $uA['id']]);

// Valid login Customer A
$lpOk = http_call("$base/login", 'GET', [], $cA);
$rOkA = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lpOk['body']), 'email' => $emailA, 'password' => 'QaPassword123!'], $cA);
tc('TC-026', 'Auth', 'Login customer valid redirect ke /customer', str_contains($rOkA['url'], '/customer') && $rOkA['code'] === 200, "URL: {$rOkA['url']}");

// Customer blocked from /admin
$rNoAdm = http_call("$base/admin", 'GET', [], $cA, false);
tc('TC-027', 'Security', 'Customer akses /admin ditolak HTTP 403', $rNoAdm['code'] === 403, "HTTP {$rNoAdm['code']}");

// Profile edit + XSS escape + Password change
$pf = http_call("$base/customer/profile", 'GET', [], $cA);
$rPf = http_call("$base/customer/profile", 'POST', [
    '_csrf' => get_csrf($pf['body']),
    'action' => 'update_profile',
    'full_name' => 'QA <script>alert(9)</script>',
    'phone' => '08127778888',
], $cA);
tc('TC-028', 'Security', 'Update profil & payload XSS di-escape', str_contains($rPf['body'], '&lt;script&gt;alert(9)&lt;/script&gt;') && !str_contains($rPf['body'], '<script>alert(9)</script>'), 'XSS ter-escape');
$pdo->prepare("UPDATE users SET full_name = 'QA Customer A' WHERE id = :id")->execute([':id' => $uA['id']]);

// ============================================================
// 4. RESERVATION, OVERLAP, SNAPSHOT, EXPIRATION, IDOR & CONCURRENCY
// ============================================================
// Customer book with tampered total_price=1
$bkGet = http_call("$base/customer/book?room_type_id=3&check_in=$d1&check_out=$d2&guests=2", 'GET', [], $cA);
$rBk = http_call("$base/customer/book", 'POST', [
    '_csrf' => get_csrf($bkGet['body']),
    'room_type_id' => 3,
    'check_in' => $d1,
    'check_out' => $d2,
    'guests' => 2,
    'total_price' => 1,
    'special_requests' => 'QA test booking',
], $cA);
$resA = $pdo->query("SELECT * FROM reservations WHERE user_id = {$uA['id']} ORDER BY id DESC LIMIT 1")->fetch();
if ($resA) $cleanupResIds[] = (int)$resA['id'];
tc('TC-029', 'Reservation', 'Buat reservasi + anti manipulasi total_price=1', (bool)$resA && (float)$resA['total_price'] === 3700000.00, $resA ? "{$resA['booking_code']} Rp {$resA['total_price']}" : 'Gagal');

// Overlap rejected
$ov = BookingService::createReservation($pdo, (int)$uA['id'], 3, $d1, $d2, 2);
tc('TC-030', 'Reservation', 'Overlap dengan pending aktif ditolak', !$ov['ok'], 'Overlap ditolak server');

// Boundary date allowed
$bnd = BookingService::createReservation($pdo, (int)$uA['id'], 3, $d2, $d3, 2);
if ($bnd['ok']) $cleanupResIds[] = (int)$bnd['reservation_id'];
tc('TC-031', 'Reservation', 'Boundary check_in==check_out diizinkan', $bnd['ok'], $bnd['ok'] ? $bnd['booking_code'] : 'Gagal');

// Master price change preserves snapshot
$pdo->exec('UPDATE room_types SET base_price = 2500000.00 WHERE id = 3');
$snap = $pdo->query("SELECT price_per_night, total_price FROM reservations WHERE id = {$resA['id']}")->fetch();
$pdo->exec('UPDATE room_types SET base_price = 1850000.00 WHERE id = 3');
tc('TC-032', 'Reservation', 'Perubahan harga master tidak ubah snapshot transaksi lama', (float)$snap['price_per_night'] === 1850000.00, "Snapshot tetap Rp {$snap['price_per_night']}");

// Lazy expiration frees unit
if ($bnd['ok']) {
    $pdo->prepare("UPDATE reservations SET expires_at = DATE_SUB(NOW(), INTERVAL 10 MINUTE) WHERE id = :id")->execute([':id' => $bnd['reservation_id']]);
    $avail = AvailabilityService::countAvailableUnits($pdo, 3, $d2, $d3);
    $stExp = $pdo->query("SELECT status FROM reservations WHERE id = {$bnd['reservation_id']}")->fetchColumn();
    tc('TC-033', 'Reservation', 'Lazy expiration ubah pending -> expired & bebaskan unit', $stExp === 'expired' && $avail === 1, "status=$stExp, avail=$avail");
}

// Maintenance unit cannot be booked
$pdo->exec("UPDATE rooms SET status = 'maintenance' WHERE room_number = '301'");
$mRes = BookingService::createReservation($pdo, (int)$uA['id'], 3, date('Y-m-d', strtotime('+70 days')), date('Y-m-d', strtotime('+71 days')), 2);
$pdo->exec("UPDATE rooms SET status = 'active' WHERE room_number = '301'");
tc('TC-034', 'Reservation', 'Kamar maintenance tidak dapat dipesan', !$mRes['ok'], 'Ditolak server');

// IDOR: Customer B tries to access Customer A's reservation
$emailB = 'qa_cust_b_' . time() . '@test.local';
$pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, account_status) VALUES ('QA Customer B', :e, :h, 'customer', 'active')")
    ->execute([':e' => $emailB, ':h' => password_hash('QaPassword123!', PASSWORD_DEFAULT)]);
$idB = (int)$pdo->lastInsertId();
$cleanupUserIds[] = $idB;
$lpB = http_call("$base/login", 'GET', [], $cB);
http_call("$base/login", 'POST', ['_csrf' => get_csrf($lpB['body']), 'email' => $emailB, 'password' => 'QaPassword123!'], $cB);
$rIdor1 = http_call("$base/customer/reservations/{$resA['id']}", 'GET', [], $cB, false);
tc('TC-035', 'Security', 'IDOR: Customer B akses reservasi Customer A ditolak', $rIdor1['code'] === 404, "HTTP {$rIdor1['code']}");

// Concurrency double-booking test (2 parallel processes for single unit 301)
$cD1 = date('Y-m-d', strtotime('+80 days'));
$cD2 = date('Y-m-d', strtotime('+82 days'));
$workerPath = sys_get_temp_dir() . '/mzr_qa_conc_worker.php';
file_put_contents($workerPath, <<<PHP
<?php
require_once '{$root}/src/Database.php';
require_once '{$root}/src/Helpers/view.php';
require_once '{$root}/src/Services/AvailabilityService.php';
require_once '{$root}/src/Services/BookingService.php';
\$pdo = Database::getConnection();
\$res = BookingService::createReservation(\$pdo, {$uA['id']}, 3, '{$cD1}', '{$cD2}', 2);
echo \$res['ok'] ? 'OK:' . \$res['reservation_id'] : 'REJECTED';
PHP
);
$p1 = proc_open("php \"$workerPath\"", [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pi1);
$p2 = proc_open("php \"$workerPath\"", [1 => ['pipe', 'w'], 2 => ['pipe', 'w']], $pi2);
$o1 = trim((string)stream_get_contents($pi1[1]));
$o2 = trim((string)stream_get_contents($pi2[1]));
fclose($pi1[1]); fclose($pi1[2]); proc_close($p1);
fclose($pi2[1]); fclose($pi2[2]); proc_close($p2);
@unlink($workerPath);
foreach ([$o1, $o2] as $oo) {
    if (str_starts_with($oo, 'OK:')) $cleanupResIds[] = (int)substr($oo, 3);
}
$okCnt = (str_starts_with($o1, 'OK:') ? 1 : 0) + (str_starts_with($o2, 'OK:') ? 1 : 0);
tc('TC-036', 'Concurrency', '2 proses paralel pesan unit 301 -> maks. 1 berhasil', $okCnt === 1, "W1=$o1, W2=$o2");

// ============================================================
// 5. PAYMENTS (CASH, TRANSFER, IDOR, VERIFY, REJECT, REFUND)
// ============================================================
$pay1 = PaymentService::createAttempt($pdo, (int)$resA['id'], (int)$uA['id'], 'bank_transfer_simulated', 'SIM-QA-TRF-' . time(), 'Simulasi transfer');
tc('TC-037', 'Payment', 'Buat payment attempt transfer simulasi', $pay1['ok'], $pay1['ok'] ? "Payment ID {$pay1['payment_id']}" : ($pay1['error'] ?? 'Err'));

// IDOR on payment detail
$rIdor2 = http_call("$base/customer/payments/{$pay1['payment_id']}", 'GET', [], $cB, false);
tc('TC-038', 'Security', 'IDOR: Customer B akses detail pembayaran A ditolak', $rIdor2['code'] === 404, "HTTP {$rIdor2['code']}");

// Customer blocked from verifying payment
$rCustPay = http_call("$base/admin/payments", 'POST', ['_csrf' => 'x', 'payment_id' => $pay1['payment_id'], 'action' => 'approve'], $cA, false);
tc('TC-039', 'Security', 'Customer mencoba verifikasi paid ditolak HTTP 403', $rCustPay['code'] === 403, "HTTP {$rCustPay['code']}");

// Admin login
$lpAdm = http_call("$base/login", 'GET', [], $cAdm);
$rAdmOk = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lpAdm['body']), 'email' => $adminEmail, 'password' => $adminPass], $cAdm);
tc('TC-040', 'Admin Auth', 'Login admin valid redirect ke /admin', str_contains($rAdmOk['url'], '/admin'), "URL: {$rAdmOk['url']}");

// Admin reject without reason fails; approve succeeds; double payment blocked; refund works
$rejNoReason = PaymentService::processVerification($pdo, (int)$pay1['payment_id'], 1, 'reject', '');
tc('TC-041', 'Payment', 'Tolak pembayaran tanpa alasan ditolak', !$rejNoReason['ok'], $rejNoReason['error'] ?? '');

$appPay = PaymentService::processVerification($pdo, (int)$pay1['payment_id'], 1, 'approve', 'Terverifikasi QA');
$dupAfterPaid = PaymentService::createAttempt($pdo, (int)$resA['id'], (int)$uA['id'], 'cash_at_hotel');
tc('TC-042', 'Payment', 'Admin verifikasi paid & percobaan bayar ganda ditolak', $appPay['ok'] && !$dupAfterPaid['ok'], 'Paid & double-pay diblokir');

// ============================================================
// 6. RESERVATION STATE MACHINE & CUSTOMER CANCEL
// ============================================================
$s1 = BookingService::transitionByAdmin($pdo, (int)$resA['id'], 'confirmed');
$s2 = BookingService::transitionByAdmin($pdo, (int)$resA['id'], 'checked_in');
$s3 = BookingService::transitionByAdmin($pdo, (int)$resA['id'], 'checked_out');
$s4 = BookingService::transitionByAdmin($pdo, (int)$resA['id'], 'confirmed'); // invalid on final state!
tc('TC-043', 'State Machine', 'pending->confirmed->checked_in->checked_out & tolak ubah status akhir', $s1['ok'] && $s2['ok'] && $s3['ok'] && !$s4['ok'], 'Seluruh transisi valid & final terkunci');

// Customer cancel pending + cash_at_hotel test
$canBk = BookingService::createReservation($pdo, (int)$uA['id'], 1, date('Y-m-d', strtotime('+90 days')), date('Y-m-d', strtotime('+91 days')), 1);
if ($canBk['ok']) $cleanupResIds[] = (int)$canBk['reservation_id'];
$cashPay = PaymentService::createAttempt($pdo, (int)$canBk['reservation_id'], (int)$uA['id'], 'cash_at_hotel');
$canAct = BookingService::cancelByCustomer($pdo, (int)$canBk['reservation_id'], (int)$uA['id'], 'Batal QA');
tc('TC-044', 'Customer', 'Pembayaran cash_at_hotel & pembatalan pending customer', $cashPay['ok'] && $canAct['ok'], 'Cash attempt tercatat & status jadi cancelled');

// ============================================================
// 7. ADMIN FULL CRUD (ROOM TYPES, ROOMS, AMENITIES, GALLERY, REPORTS, USERS)
// ============================================================
// Room Type CRUD + negative price validation + archive when referenced
$pRt = http_call("$base/admin/room-types", 'GET', [], $cAdm);
$rRtNeg = http_call("$base/admin/room-types", 'POST', ['_csrf' => get_csrf($pRt['body']), 'action' => 'create', 'name' => 'Bad', 'max_guests' => 0, 'base_price' => -5], $cAdm);
tc('TC-045', 'Admin CRUD', 'Tipe kamar harga negatif/tamu 0 ditolak', str_contains($rRtNeg['body'], 'Validasi gagal'), 'Ditolak server');

$pRt2 = http_call("$base/admin/room-types", 'GET', [], $cAdm);
http_call("$base/admin/room-types", 'POST', ['_csrf' => get_csrf($pRt2['body']), 'action' => 'create', 'name' => 'QA Suite', 'slug' => 'qa-suite-tmp', 'max_guests' => 3, 'base_price' => 1400000, 'status' => 'active'], $cAdm);
$rtId = (int)$pdo->query("SELECT id FROM room_types WHERE slug = 'qa-suite-tmp'")->fetchColumn();
if ($rtId > 0) $cleanupRtIds[] = $rtId;

// Room CRUD + duplicate room_number
$pRm = http_call("$base/admin/rooms", 'GET', [], $cAdm);
http_call("$base/admin/rooms", 'POST', ['_csrf' => get_csrf($pRm['body']), 'action' => 'create', 'room_number' => '909', 'room_type_id' => $rtId, 'floor_label' => 'Lantai 9', 'status' => 'active'], $cAdm);
$rmId = (int)$pdo->query("SELECT id FROM rooms WHERE room_number = '909'")->fetchColumn();
if ($rmId > 0) $cleanupRoomIds[] = $rmId;
$pRmDup = http_call("$base/admin/rooms", 'GET', [], $cAdm);
$rRmDup = http_call("$base/admin/rooms", 'POST', ['_csrf' => get_csrf($pRmDup['body']), 'action' => 'create', 'room_number' => '909', 'room_type_id' => $rtId, 'status' => 'active'], $cAdm);
tc('TC-046', 'Admin CRUD', 'Unit kamar unik tersimpan & nomor duplikat ditolak', $rmId > 0 && str_contains($rRmDup['body'], 'sudah digunakan'), "Unit 909 ID=$rmId & duplikat ditolak");

// Archive referenced room_type instead of hard delete
$pRtDel = http_call("$base/admin/room-types", 'GET', [], $cAdm);
http_call("$base/admin/room-types", 'POST', ['_csrf' => get_csrf($pRtDel['body']), 'action' => 'delete', 'id' => $rtId], $cAdm);
$rtSt = (string)$pdo->query("SELECT status FROM room_types WHERE id = {$rtId}")->fetchColumn();
tc('TC-047', 'Admin CRUD', 'Hapus tipe kamar berelasi -> diarsipkan (inactive)', $rtSt === 'inactive', "Status menjadi '$rtSt'");

// Gallery Upload: valid PNG, reject .php, reject oversized >2MB
$tmpPng = sys_get_temp_dir() . '/qa_valid.png';
file_put_contents($tmpPng, base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAwMCAO+ip1sAAAAASUVORK5CYII='));
$pGal = http_call("$base/admin/gallery", 'GET', [], $cAdm);
http_call("$base/admin/gallery", 'POST', ['_csrf' => get_csrf($pGal['body']), 'action' => 'upload', 'room_type_id' => 1, 'alt_text' => 'QA PNG Valid', 'image' => new CURLFile($tmpPng, 'image/png', 'qa_valid.png')], $cAdm, true, true);
$gRow = $pdo->query("SELECT * FROM room_images WHERE alt_text = 'QA PNG Valid' ORDER BY id DESC LIMIT 1")->fetch();
tc('TC-048', 'Upload', 'Upload gambar PNG valid tersimpan dengan nama acak', (bool)$gRow, $gRow ? $gRow['image_path'] : 'Gagal');
if ($gRow) {
    delete_uploaded_image($gRow['image_path']);
    $pdo->prepare('DELETE FROM room_images WHERE id = :id')->execute([':id' => $gRow['id']]);
}

$tmpPhp = sys_get_temp_dir() . '/qa_shell.php';
file_put_contents($tmpPhp, '<?php echo 1; ?>');
$pGal2 = http_call("$base/admin/gallery", 'GET', [], $cAdm);
$rBadUp = http_call("$base/admin/gallery", 'POST', ['_csrf' => get_csrf($pGal2['body']), 'action' => 'upload', 'room_type_id' => 1, 'alt_text' => 'QA PHP', 'image' => new CURLFile($tmpPhp, 'application/x-php', 'qa_shell.php')], $cAdm, true, true);
tc('TC-049', 'Security', 'Upload file executable .php ditolak server', str_contains($rBadUp['body'], 'Format file tidak didukung'), 'Upload .php ditolak');
@unlink($tmpPng); @unlink($tmpPhp);

// Reports: paid-only revenue & CSV export
$rep = ReportService::getFilteredReport($pdo);
$sumDb = (float)$pdo->query("SELECT COALESCE(SUM(amount),0) FROM payments WHERE payment_status = 'paid'")->fetchColumn();
$rCsv = http_call("$base/admin/reports?export=csv", 'GET', [], $cAdm);
tc('TC-050', 'Reports', 'Pendapatan hanya status paid & ekspor CSV valid', (float)$rep['summary']['total_paid_revenue'] === $sumDb && str_contains($rCsv['headers'], 'text/csv'), "Revenue Rp {$sumDb}, CSV HTTP {$rCsv['code']}");

// Admin self-protection safeguard in /admin/users
$pUsr = http_call("$base/admin/users", 'GET', [], $cAdm);
$rSelf = http_call("$base/admin/users", 'POST', ['_csrf' => get_csrf($pUsr['body']), 'action' => 'toggle_status', 'id' => 1], $cAdm);
$admSt = (string)$pdo->query('SELECT account_status FROM users WHERE id = 1')->fetchColumn();
tc('TC-051', 'Admin Security', 'Admin tidak bisa menonaktifkan akun sendiri', $admSt === 'active' && str_contains($rSelf['body'], 'tidak dapat mengubah'), "Admin status tetap '$admSt'");

// Logout POST destroys session
$pDashA = http_call("$base/customer", 'GET', [], $cA);
http_call("$base/logout", 'POST', ['_csrf' => get_csrf($pDashA['body'])], $cA);
$rAfterOut = http_call("$base/customer", 'GET', [], $cA, false);
tc('TC-052', 'Auth', 'POST /logout hancurkan session customer', $rAfterOut['code'] === 302 && str_contains($rAfterOut['headers'], '/login'), "Redirect HTTP {$rAfterOut['code']}");

// ============================================================
// 8. MULTI-ROLE RBAC & END-TO-END WORKER WORKFLOW (TC-054..TC-068)
// ============================================================

// TC-054: Guest blocked from /worker (redirect /login)
$rGWk = http_call("$base/worker", 'GET', [], null, false);
tc('TC-054', 'Multi-Role', 'Guest akses /worker diarahkan ke /login', $rGWk['code'] === 302 && str_contains($rGWk['headers'], '/login'), "HTTP {$rGWk['code']}");

// TC-055: Guest blocked from /admin (redirect /login)
$rGAdm = http_call("$base/admin", 'GET', [], null, false);
tc('TC-055', 'Multi-Role', 'Guest akses /admin diarahkan ke /login', $rGAdm['code'] === 302 && str_contains($rGAdm['headers'], '/login'), "HTTP {$rGAdm['code']}");

// TC-056: Customer blocked from /worker (HTTP 403)
$rCWk = http_call("$base/worker", 'GET', [], $cB, false);
tc('TC-056', 'Multi-Role', 'Customer akses /worker ditolak HTTP 403', $rCWk['code'] === 403, "HTTP {$rCWk['code']}");

// TC-057: Admin creates a Worker account via /admin/workers (Alur 7)
$emailW = 'qa_worker_' . time() . '@test.local';
$pAdmWk = http_call("$base/admin/workers", 'GET', [], $cAdm);
http_call("$base/admin/workers", 'POST', [
    '_csrf' => get_csrf($pAdmWk['body']),
    'action' => 'create_worker',
    'full_name' => 'QA Worker Staf',
    'email' => $emailW,
    'phone' => '08123334444',
    'password' => 'WorkerPass123!',
], $cAdm);
$stW = $pdo->prepare('SELECT * FROM users WHERE email = :e');
$stW->execute([':e' => $emailW]);
$uW = $stW->fetch();
if ($uW) $cleanupUserIds[] = (int)$uW['id'];
tc('TC-057', 'Admin Worker', 'Admin berhasil membuat akun Worker (role=worker)', (bool)$uW && $uW['role'] === 'worker', $uW ? "ID {$uW['id']}, role={$uW['role']}" : 'Gagal');

// TC-058: Worker login redirects to /worker
$lpW = http_call("$base/login", 'GET', [], $cWk);
$rWOk = http_call("$base/login", 'POST', ['_csrf' => get_csrf($lpW['body']), 'email' => $emailW, 'password' => 'WorkerPass123!'], $cWk);
tc('TC-058', 'Worker Auth', 'Login Worker diarahkan ke /worker', str_contains($rWOk['url'], '/worker') && $rWOk['code'] === 200, "URL: {$rWOk['url']}");

// TC-059..TC-062: Worker RBAC boundaries (cannot access /admin, cannot change prices, cannot verify payments, cannot access /customer)
$rWAdm = http_call("$base/admin", 'GET', [], $cWk, false);
tc('TC-059', 'Multi-Role', 'Worker akses /admin ditolak HTTP 403', $rWAdm['code'] === 403, "HTTP {$rWAdm['code']}");

$rWPrice = http_call("$base/admin/room-types", 'POST', ['_csrf' => 'x', 'action' => 'update', 'id' => 1, 'base_price' => 1], $cWk, false);
tc('TC-060', 'Multi-Role', 'Worker mencoba ubah harga kamar ditolak HTTP 403', $rWPrice['code'] === 403, "HTTP {$rWPrice['code']}");

$rWPay = http_call("$base/admin/payments", 'POST', ['_csrf' => 'x', 'action' => 'approve', 'payment_id' => 1], $cWk, false);
tc('TC-061', 'Multi-Role', 'Worker mencoba verifikasi pembayaran ditolak HTTP 403', $rWPay['code'] === 403, "HTTP {$rWPay['code']}");

$rWCust = http_call("$base/customer", 'GET', [], $cWk, false);
tc('TC-062', 'Multi-Role', 'Worker akses /customer ditolak HTTP 403', $rWCust['code'] === 403, "HTTP {$rWCust['code']}");

// TC-063..TC-065: Worker E2E Check-In (Alur 4) -> Check-Out (Alur 5) -> Update Operational Status
$wkBk = BookingService::createReservation($pdo, (int)$uA['id'], 1, date('Y-m-d', strtotime('+100 days')), date('Y-m-d', strtotime('+102 days')), 2);
if ($wkBk['ok']) $cleanupResIds[] = (int)$wkBk['reservation_id'];
BookingService::transitionByAdmin($pdo, (int)$wkBk['reservation_id'], 'confirmed');
$wkRoomId = (int)$pdo->query("SELECT room_id FROM reservations WHERE id = {$wkBk['reservation_id']}")->fetchColumn();

$pArr = http_call("$base/worker/arrivals", 'GET', [], $cWk);
http_call("$base/worker/arrivals/{$wkBk['reservation_id']}/check-in", 'POST', ['_csrf' => get_csrf($pArr['body'])], $cWk);
$stAfterCi = (string)$pdo->query("SELECT status FROM reservations WHERE id = {$wkBk['reservation_id']}")->fetchColumn();
$opAfterCi = (string)$pdo->query("SELECT operational_status FROM rooms WHERE id = {$wkRoomId}")->fetchColumn();
tc('TC-063', 'Worker E2E', 'Worker proses Check-In -> reservation checked_in & room occupied', $stAfterCi === 'checked_in' && $opAfterCi === 'occupied', "res=$stAfterCi, op=$opAfterCi");

$pDep = http_call("$base/worker/departures", 'GET', [], $cWk);
http_call("$base/worker/departures/{$wkBk['reservation_id']}/check-out", 'POST', ['_csrf' => get_csrf($pDep['body'])], $cWk);
$stAfterCo = (string)$pdo->query("SELECT status FROM reservations WHERE id = {$wkBk['reservation_id']}")->fetchColumn();
$opAfterCo = (string)$pdo->query("SELECT operational_status FROM rooms WHERE id = {$wkRoomId}")->fetchColumn();
tc('TC-064', 'Worker E2E', 'Worker proses Check-Out -> reservation checked_out & room cleaning', $stAfterCo === 'checked_out' && $opAfterCo === 'cleaning', "res=$stAfterCo, op=$opAfterCo");

$pWRm = http_call("$base/worker/rooms", 'GET', [], $cWk);
http_call("$base/worker/rooms/status", 'POST', ['_csrf' => get_csrf($pWRm['body']), 'room_id' => $wkRoomId, 'operational_status' => 'available'], $cWk);
$opAfterCln = (string)$pdo->query("SELECT operational_status FROM rooms WHERE id = {$wkRoomId}")->fetchColumn();
tc('TC-065', 'Worker E2E', 'Worker perbarui status kebersihan cleaning -> available', $opAfterCln === 'available', "op=$opAfterCln");

// TC-066: Worker reports room issue (Alur 6) -> Admin resolves it
$pWRm2 = http_call("$base/worker/rooms", 'GET', [], $cWk);
http_call("$base/worker/issues", 'POST', ['_csrf' => get_csrf($pWRm2['body']), 'room_id' => $wkRoomId, 'issue_type' => 'inspection', 'description' => 'QA lampu kamar perlu dicek'], $cWk);
$issRow = $pdo->query("SELECT * FROM room_issue_reports WHERE reported_by = {$uW['id']} ORDER BY id DESC LIMIT 1")->fetch();
if ($issRow) $cleanupIssueIds[] = (int)$issRow['id'];
$resIss = $issRow ? WorkerService::updateIssueStatusByAdmin($pdo, (int)$issRow['id'], 1, 'resolved', 'Sudah diperbaiki QA') : ['ok' => false];
$issFinal = $issRow ? (string)$pdo->query("SELECT status FROM room_issue_reports WHERE id = {$issRow['id']}")->fetchColumn() : '';
tc('TC-066', 'Worker E2E', 'Worker lapor masalah kamar & Admin selesaikan -> resolved', $resIss['ok'] && $issFinal === 'resolved', "issue status=$issFinal");

// TC-067: Worker activity logs recorded in DB
$logCnt = (int)$pdo->query("SELECT COUNT(*) FROM worker_activity_logs WHERE user_id = {$uW['id']}")->fetchColumn();
tc('TC-067', 'Audit Log', 'Seluruh tindakan Worker tercatat di worker_activity_logs', $logCnt >= 4, "Tercatat {$logCnt} entri log");

// TC-068: Worker logout POST destroys session
$pWDash = http_call("$base/worker", 'GET', [], $cWk);
http_call("$base/logout", 'POST', ['_csrf' => get_csrf($pWDash['body'])], $cWk);
$rWAfterOut = http_call("$base/worker", 'GET', [], $cWk, false);
tc('TC-068', 'Worker Auth', 'POST /logout hancurkan session Worker', $rWAfterOut['code'] === 302 && str_contains($rWAfterOut['headers'], '/login'), "Redirect HTTP {$rWAfterOut['code']}");

// ============================================================
// 8B. AUDIT REMEDIATION TESTS (TC-069..TC-072)
// ============================================================
// TC-069: Operational status 'cleaning' excludes room from AvailabilityService & BookingService
$pdo->exec("UPDATE rooms SET operational_status = 'cleaning' WHERE room_number = '301'");
$clnD1 = date('Y-m-d', strtotime('+115 days'));
$clnD2 = date('Y-m-d', strtotime('+117 days'));
$availCln = AvailabilityService::countAvailableUnits($pdo, 3, $clnD1, $clnD2);
$bkCln = BookingService::createReservation($pdo, (int)$uA['id'], 3, $clnD1, $clnD2, 2);
$pdo->exec("UPDATE rooms SET operational_status = 'available' WHERE room_number = '301'");
tc('TC-069', 'Audit Rules', 'Kamar berstatus cleaning tidak tersedia & ditolak BookingService', $availCln === 0 && !$bkCln['ok'], "avail=$availCln, book_ok=" . ($bkCln['ok'] ? '1' : '0'));

// TC-070: Two pre-created payment attempts -> approving #1 succeeds, approving #2 is rejected
$dpBk = BookingService::createReservation($pdo, (int)$uA['id'], 1, date('Y-m-d', strtotime('+120 days')), date('Y-m-d', strtotime('+122 days')), 2);
if ($dpBk['ok']) {
    $cleanupResIds[] = (int)$dpBk['reservation_id'];
    $pa1 = PaymentService::createAttempt($pdo, (int)$dpBk['reservation_id'], (int)$uA['id'], 'bank_transfer_simulated', 'SIM-QA-DP1-' . time(), 'Attempt 1');
    $pa2 = PaymentService::createAttempt($pdo, (int)$dpBk['reservation_id'], (int)$uA['id'], 'bank_transfer_simulated', 'SIM-QA-DP2-' . time(), 'Attempt 2');
    $v1 = ($pa1['ok']) ? PaymentService::processVerification($pdo, (int)$pa1['payment_id'], 1, 'approve', 'Approve #1') : ['ok' => false];
    $v2 = ($pa2['ok']) ? PaymentService::processVerification($pdo, (int)$pa2['payment_id'], 1, 'approve', 'Approve #2') : ['ok' => true];
    tc('TC-070', 'Audit Payment', 'Dua payment attempt: verifikasi kedua ditolak setelah pertama paid', $v1['ok'] && !$v2['ok'], 'v1=' . ($v1['ok'] ? 'OK' : 'FAIL') . ', v2=' . ($v2['ok'] ? 'OK' : 'REJECTED'));
} else {
    tc('TC-070', 'Audit Payment', 'Dua payment attempt: verifikasi kedua ditolak setelah pertama paid', false, 'Gagal membuat reservasi uji');
}

// TC-071: Worker cannot manually mark occupied room with active checked_in reservation as available
$occBk = BookingService::createReservation($pdo, (int)$uA['id'], 1, date('Y-m-d', strtotime('+130 days')), date('Y-m-d', strtotime('+132 days')), 2);
if ($occBk['ok']) {
    $cleanupResIds[] = (int)$occBk['reservation_id'];
    BookingService::transitionByAdmin($pdo, (int)$occBk['reservation_id'], 'confirmed', null, 1);
    BookingService::transitionByAdmin($pdo, (int)$occBk['reservation_id'], 'checked_in', null, 1);
    $occRoomId = (int)$pdo->query("SELECT room_id FROM reservations WHERE id = {$occBk['reservation_id']}")->fetchColumn();
    $blockOp = WorkerService::updateRoomOperationalStatus($pdo, $occRoomId, 'available', (int)$uW['id']);
    BookingService::transitionByAdmin($pdo, (int)$occBk['reservation_id'], 'checked_out', null, 1);
    $pdo->prepare("UPDATE rooms SET operational_status = 'available' WHERE id = :id")->execute([':id' => $occRoomId]);
    tc('TC-071', 'Audit Ops', 'Ubah status operasional kamar occupied berpenghuni ke available ditolak', !$blockOp['ok'], $blockOp['ok'] ? 'Lolos' : ($blockOp['error'] ?? 'Ditolak'));
} else {
    tc('TC-071', 'Audit Ops', 'Ubah status operasional kamar occupied berpenghuni ke available ditolak', false, 'Gagal membuat reservasi uji');
}

// TC-072: CSV export neutralizes formula injection (=SUM(1,2) -> '=SUM(1,2))
$csvEmail = 'qa_csv_' . time() . '@test.local';
$pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, account_status) VALUES ('=SUM(1,2)', :e, :h, 'customer', 'active')")
    ->execute([':e' => $csvEmail, ':h' => password_hash('QaPassword123!', PASSWORD_DEFAULT)]);
$csvUid = (int)$pdo->lastInsertId();
$cleanupUserIds[] = $csvUid;
$csvBk = BookingService::createReservation($pdo, $csvUid, 1, date('Y-m-d', strtotime('+140 days')), date('Y-m-d', strtotime('+141 days')), 1);
if ($csvBk['ok']) $cleanupResIds[] = (int)$csvBk['reservation_id'];
$rCsvSafe = http_call("$base/admin/reports?export=csv", 'GET', [], $cAdm);
tc('TC-072', 'Audit Security', 'Ekspor CSV menetralkan formula injection (=SUM(1,2) -> \'=SUM(1,2))', str_contains($rCsvSafe['body'], "'=SUM(1,2)"), str_contains($rCsvSafe['body'], "'=SUM(1,2)") ? 'Formula dinetralkan dengan prefix apostrof' : 'Formula tidak dinetralkan');

// ============================================================
// 9. DATABASE REFERENTIAL INTEGRITY
// ============================================================
$orpRooms = (int)$pdo->query('SELECT COUNT(*) FROM rooms r LEFT JOIN room_types rt ON rt.id = r.room_type_id WHERE rt.id IS NULL')->fetchColumn();
$orpRes = (int)$pdo->query('SELECT COUNT(*) FROM reservations res LEFT JOIN users u ON u.id = res.user_id LEFT JOIN rooms r ON r.id = res.room_id WHERE u.id IS NULL OR r.id IS NULL')->fetchColumn();
$orpPay = (int)$pdo->query('SELECT COUNT(*) FROM payments p LEFT JOIN reservations res ON res.id = p.reservation_id WHERE res.id IS NULL')->fetchColumn();
tc('TC-053', 'DB Integrity', 'Nol record yatim (orphan) pada rooms, reservations, payments', ($orpRooms + $orpRes + $orpPay) === 0, "Orphans: rooms=$orpRooms, res=$orpRes, pay=$orpPay");

} finally {
    // Guaranteed cleanup even if an exception or fatal test error occurs
    foreach ($cleanupIssueIds as $iid) {
        $pdo->prepare('DELETE FROM room_issue_reports WHERE id = :id')->execute([':id' => $iid]);
    }
    if (!empty($uW['id'])) {
        $pdo->prepare('DELETE FROM worker_activity_logs WHERE user_id = :id')->execute([':id' => $uW['id']]);
    }
    $pdo->prepare("DELETE FROM worker_activity_logs WHERE description LIKE '%QA%' OR description LIKE '%masalah #%' OR action_type LIKE 'admin_status_%'")->execute();
    foreach ($cleanupResIds as $rid) {
        $pdo->prepare('DELETE FROM payments WHERE reservation_id = :id')->execute([':id' => $rid]);
        $pdo->prepare('DELETE FROM reservations WHERE id = :id')->execute([':id' => $rid]);
    }
    foreach ($cleanupUserIds as $uid) {
        $pdo->prepare('DELETE FROM users WHERE id = :id')->execute([':id' => $uid]);
    }
    foreach ($cleanupRoomIds as $rmid) {
        $pdo->prepare('DELETE FROM rooms WHERE id = :id')->execute([':id' => $rmid]);
    }
    foreach ($cleanupRtIds as $rtid) {
        $pdo->prepare('DELETE FROM room_types WHERE id = :id')->execute([':id' => $rtid]);
    }
    if ($wkRoomId > 0) {
        $pdo->prepare("UPDATE rooms SET operational_status = 'available' WHERE id = :id")->execute([':id' => $wkRoomId]);
    }
    if ($origRt3Price > 0) {
        $pdo->prepare('UPDATE room_types SET base_price = :p WHERE id = 3')->execute([':p' => $origRt3Price]);
    }
    if ($origRoom301) {
        $pdo->prepare('UPDATE rooms SET status = :s, operational_status = :op WHERE id = :id')
            ->execute([':s' => $origRoom301['status'], ':op' => $origRoom301['operational_status'], ':id' => $origRoom301['id']]);
    }
    @unlink($cA); @unlink($cB); @unlink($cAdm); @unlink($cWk);
}

$pass = count(array_filter($results, fn($x) => $x['status'] === 'PASS'));
$fail = count($results) - $pass;
echo "\n=== FULL SYSTEM QA SUMMARY: {$pass}/" . count($results) . " PASS, {$fail} FAIL ===\n";

if ($jsonOut !== '') {
    file_put_contents($jsonOut, json_encode($results, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));
}
exit($fail > 0 ? 1 : 0);
