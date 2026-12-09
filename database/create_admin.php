<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') {
    http_response_code(403);
    exit('Script ini hanya dapat dijalankan melalui CLI.');
}

require_once dirname(__DIR__) . '/src/Database.php';

$options = getopt('', ['name::', 'email::', 'password::']);

$name = trim((string)($options['name'] ?? ''));
if ($name === '') {
    echo 'Nama lengkap admin [Admin MozaRela]: ';
    $input = trim((string)fgets(STDIN));
    $name = $input !== '' ? $input : 'Admin MozaRela';
}

$email = trim((string)($options['email'] ?? ''));
if ($email === '') {
    echo 'Email admin: ';
    $email = trim((string)fgets(STDIN));
}
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    fwrite(STDERR, "Error: Format email tidak valid.\n");
    exit(1);
}

$password = (string)($options['password'] ?? '');
if ($password === '') {
    echo 'Password admin (min. 8 karakter): ';
    $password = trim((string)fgets(STDIN));
}
if (strlen($password) < 8) {
    fwrite(STDERR, "Error: Password minimal 8 karakter.\n");
    exit(1);
}

$pdo = Database::getConnection();
$hash = password_hash($password, PASSWORD_DEFAULT);

$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$stmt->execute([':email' => strtolower($email)]);
$existing = $stmt->fetch();

if ($existing) {
    $upd = $pdo->prepare("UPDATE users SET full_name = :name, password_hash = :hash, role = 'admin', account_status = 'active' WHERE id = :id");
    $upd->execute([
        ':name' => $name,
        ':hash' => $hash,
        ':id'   => $existing['id'],
    ]);
    echo "Akun admin diperbarui: {$email} (ID: {$existing['id']})\n";
} else {
    $ins = $pdo->prepare("INSERT INTO users (full_name, email, password_hash, role, account_status) VALUES (:name, :email, :hash, 'admin', 'active')");
    $ins->execute([
        ':name'  => $name,
        ':email' => strtolower($email),
        ':hash'  => $hash,
    ]);
    echo "Akun admin berhasil dibuat: {$email} (ID: " . $pdo->lastInsertId() . ")\n";
}
