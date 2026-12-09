<?php
declare(strict_types=1);

return [
    'app_name' => 'MozaRela',
    'base_url' => '/mozarela',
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
