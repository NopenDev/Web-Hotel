<?php
declare(strict_types=1);

function absolute_url(string $path = ''): string
{
    $scheme = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') ? 'https' : 'http';
    $rawHost = strtolower(trim((string)($_SERVER['HTTP_HOST'] ?? 'localhost')));
    $allowed = (array)app_config('allowed_hosts', ['localhost', '127.0.0.1']);

    $host = 'localhost';
    if (preg_match('/^([a-z0-9.\-]+)(?::(\d{1,5}))?$/', $rawHost, $m)) {
        $hostname = $m[1];
        $port = isset($m[2]) ? ':' . $m[2] : '';
        if (in_array($hostname, $allowed, true)) {
            $host = $hostname . $port;
        }
    }

    return $scheme . '://' . $host . url($path);
}

function build_hotel_json_ld(array $settings, array $facilities = []): array
{
    $heroPath = file_exists(dirname(__DIR__, 2) . '/assets/img/hero-lobby.jpg')
        ? absolute_url('/assets/img/hero-lobby.jpg')
        : (file_exists(dirname(__DIR__, 2) . '/assets/img/hero-lobby.png')
            ? absolute_url('/assets/img/hero-lobby.png')
            : absolute_url('/assets/img/placeholders/hotel-hero-placeholder.svg'));

    $priceRange = null;
    try {
        $pdo = Database::getConnection();
        $row = $pdo->query("SELECT MIN(base_price) AS min_p, MAX(base_price) AS max_p FROM room_types WHERE status = 'active'")->fetch();
        if ($row && $row['min_p'] !== null && $row['max_p'] !== null) {
            $minFmt = 'IDR ' . number_format((float)$row['min_p'], 0, ',', '.');
            $maxFmt = 'IDR ' . number_format((float)$row['max_p'], 0, ',', '.');
            $priceRange = ($minFmt === $maxFmt) ? $minFmt : ($minFmt . ' - ' . $maxFmt);
        }
    } catch (Throwable) {
        $priceRange = null;
    }

    $schema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'Hotel',
        'name'        => $settings['hotel_name'] ?: 'MozaRela',
        'description' => $settings['description'] ?: ($settings['tagline'] ?: 'Hotel butik bernuansa warm minimalist dengan reservasi kamar langsung.'),
        'url'         => absolute_url('/'),
        'image'       => $heroPath,
    ];
    if ($priceRange !== null) {
        $schema['priceRange'] = $priceRange;
    }

    if (!empty($settings['phone'])) {
        $schema['telephone'] = $settings['phone'];
    }
    if (!empty($settings['email'])) {
        $schema['email'] = $settings['email'];
    }
    if (!empty($settings['address'])) {
        $schema['address'] = [
            '@type'         => 'PostalAddress',
            'streetAddress' => $settings['address'],
        ];
    }
    if (!empty($settings['check_in_time'])) {
        $schema['checkinTime'] = substr((string)$settings['check_in_time'], 0, 5);
    }
    if (!empty($settings['check_out_time'])) {
        $schema['checkoutTime'] = substr((string)$settings['check_out_time'], 0, 5);
    }
    if (!empty($facilities)) {
        $schema['amenityFeature'] = array_map(static fn(array $f): array => [
            '@type' => 'LocationFeatureSpecification',
            'name'  => $f['name'],
            'value' => true,
        ], $facilities);
    }

    return $schema;
}

function build_room_json_ld(array $roomType, array $amenities, ?string $imagePath, array $settings): array
{
    $roomUrl = absolute_url('/rooms/' . urlencode((string)$roomType['slug']));
    $imgUrl = $imagePath
        ? absolute_url('/' . ltrim($imagePath, '/'))
        : absolute_url('/assets/img/placeholders/room-placeholder.svg');

    $roomSchema = [
        '@context'    => 'https://schema.org',
        '@type'       => 'HotelRoom',
        'name'        => $roomType['name'],
        'description' => $roomType['description'] ?: ('Kamar ' . $roomType['name'] . ' di ' . ($settings['hotel_name'] ?: 'MozaRela')),
        'url'         => $roomUrl,
        'image'       => $imgUrl,
        'occupancy'   => [
            '@type'    => 'QuantitativeValue',
            'maxValue' => (int)$roomType['max_guests'],
            'unitText' => 'tamu',
        ],
        'offers' => [
            '@type'         => 'Offer',
            'price'         => (float)$roomType['base_price'],
            'priceCurrency' => 'IDR',
            'availability'  => 'https://schema.org/InStock',
            'url'           => $roomUrl,
        ],
    ];

    if (!empty($amenities)) {
        $roomSchema['amenityFeature'] = array_map(static fn(array $a): array => [
            '@type' => 'LocationFeatureSpecification',
            'name'  => $a['name'],
            'value' => true,
        ], $amenities);
    }

    $breadcrumbSchema = [
        '@context'        => 'https://schema.org',
        '@type'           => 'BreadcrumbList',
        'itemListElement' => [
            ['@type' => 'ListItem', 'position' => 1, 'name' => 'Beranda', 'item' => absolute_url('/')],
            ['@type' => 'ListItem', 'position' => 2, 'name' => 'Kamar', 'item' => absolute_url('/rooms')],
            ['@type' => 'ListItem', 'position' => 3, 'name' => $roomType['name'], 'item' => $roomUrl],
        ],
    ];

    return [$roomSchema, $breadcrumbSchema];
}

function build_faq_json_ld(array $settings): array
{
    $ci = !empty($settings['check_in_time']) ? substr((string)$settings['check_in_time'], 0, 5) : 'mengikuti kebijakan resmi hotel yang diatur pengelola';
    $co = !empty($settings['check_out_time']) ? substr((string)$settings['check_out_time'], 0, 5) : 'mengikuti kebijakan resmi hotel yang diatur pengelola';
    $policy = !empty($settings['cancellation_policy'])
        ? $settings['cancellation_policy']
        : 'Pelanggan dapat membatalkan reservasi yang masih berstatus Menunggu Konfirmasi (pending) langsung melalui halaman Detail Reservasi.';

    return [
        '@context'   => 'https://schema.org',
        '@type'      => 'FAQPage',
        'mainEntity' => [
            [
                '@type' => 'Question',
                'name'  => 'Bagaimana cara memesan kamar di ' . ($settings['hotel_name'] ?: 'MozaRela') . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => 'Pilih tanggal check-in, check-out, dan jumlah tamu pada kolom pencarian ketersediaan, pilih tipe kamar yang diinginkan, lalu masuk sebagai pelanggan untuk menyelesaikan reservasi dan mendapatkan kode booking unik.',
                ],
            ],
            [
                '@type' => 'Question',
                'name'  => 'Kapan jam check-in dan check-out di ' . ($settings['hotel_name'] ?: 'MozaRela') . '?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => "Jam check-in adalah {$ci} dan jam check-out adalah {$co}.",
                ],
            ],
            [
                '@type' => 'Question',
                'name'  => 'Bagaimana kebijakan pembatalan reservasi?',
                'acceptedAnswer' => [
                    '@type' => 'Answer',
                    'text'  => $policy,
                ],
            ],
        ],
    ];
}
