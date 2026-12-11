<?php
declare(strict_types=1);

return [
    'app_name' => 'MozaRela',
    // Ubah ke '' jika aplikasi dipasang di root domain (bukan subfolder /mozarela)
    'base_url' => '/mozarela',
    // Daftar host yang diizinkan untuk canonical URL, Open Graph, dan sitemap (mencegah Host Header Injection)
    'allowed_hosts' => ['localhost', '127.0.0.1'],
    'timezone' => 'Asia/Jakarta',
    'pending_expiry_minutes' => 30,
    'debug' => false,
    'upload' => [
        'max_bytes' => 2 * 1024 * 1024, // 2 MB
        'allowed_mimes' => [
            'image/jpeg' => 'jpg',
            'image/png'  => 'png',
            'image/webp' => 'webp',
        ],
        'dir' => dirname(__DIR__) . '/assets/img/uploads',
        'public_prefix' => 'assets/img/uploads',
    ],
];
