<?php
declare(strict_types=1);

function handle_image_upload(array $file): array
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return ['ok' => false, 'error' => 'Gagal mengunggah file gambar. Pastikan file dipilih dengan benar.'];
    }

    $cfg = app_config('upload');
    $maxBytes = (int)$cfg['max_bytes'];
    if (($file['size'] ?? 0) <= 0 || ($file['size'] ?? 0) > $maxBytes) {
        return ['ok' => false, 'error' => 'Ukuran file maksimal 2 MB.'];
    }

    $tmpPath = (string)($file['tmp_name'] ?? '');
    if (!is_uploaded_file($tmpPath)) {
        return ['ok' => false, 'error' => 'Sumber file unggahan tidak valid.'];
    }

    // Strict MIME check via finfo + getimagesize
    $finfo = new finfo(FILEINFO_MIME_TYPE);
    $mime = (string)$finfo->file($tmpPath);
    $allowed = $cfg['allowed_mimes'];
    if (!isset($allowed[$mime])) {
        return ['ok' => false, 'error' => 'Format file tidak didukung. Gunakan JPG, PNG, atau WEBP.'];
    }

    if (@getimagesize($tmpPath) === false) {
        return ['ok' => false, 'error' => 'File bukan gambar yang valid.'];
    }

    // Reject dangerous original names with double extensions like .php.jpg
    $origName = strtolower((string)($file['name'] ?? ''));
    if (preg_match('/\.(php|phtml|phar|exe|sh|bat|js|html)\b/i', $origName)) {
        return ['ok' => false, 'error' => 'Nama file tidak diizinkan demi keamanan.'];
    }

    $ext = $allowed[$mime];
    $randomName = 'room_' . date('Ymd_His') . '_' . bin2hex(random_bytes(8)) . '.' . $ext;
    $uploadDir = rtrim((string)$cfg['dir'], '/\\');
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0755, true);
    }

    $destPath = $uploadDir . DIRECTORY_SEPARATOR . $randomName;
    if (!move_uploaded_file($tmpPath, $destPath)) {
        return ['ok' => false, 'error' => 'Gagal menyimpan file gambar di server.'];
    }

    return [
        'ok'   => true,
        'path' => rtrim((string)$cfg['public_prefix'], '/') . '/' . $randomName,
    ];
}

function delete_uploaded_image(?string $relativePath): void
{
    if (!$relativePath) {
        return;
    }
    $prefix = rtrim((string)app_config('upload')['public_prefix'], '/') . '/';
    if (!str_starts_with($relativePath, $prefix)) {
        return;
    }
    $full = dirname(__DIR__, 2) . '/' . ltrim($relativePath, '/');
    if (is_file($full)) {
        @unlink($full);
    }
}
