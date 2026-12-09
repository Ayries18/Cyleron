<?php

return [
    'brand' => [
        'name' => 'Cyleron',
        'tagline' => 'Wear Your Move',
        'email' => env('CYLERON_EMAIL', 'halo@cyleron.id'),
        'whatsapp' => env('CYLERON_WHATSAPP', '6281234567890'),
        'instagram' => '@cyleron.id',
        'origin_address' => 'Jl. Kemang Raya No. 42, Jakarta Selatan, DKI Jakarta 12730',
    ],

    'midtrans' => [
        'server_key' => env('MIDTRANS_SERVER_KEY', ''),
        'client_key' => env('MIDTRANS_CLIENT_KEY', ''),
        'is_production' => (bool) env('MIDTRANS_IS_PRODUCTION', false),
        'snap_url' => (bool) env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/v1/transactions'
            : 'https://app.sandbox.midtrans.com/snap/v1/transactions',
        'snap_js_url' => (bool) env('MIDTRANS_IS_PRODUCTION', false)
            ? 'https://app.midtrans.com/snap/snap.js'
            : 'https://app.sandbox.midtrans.com/snap/snap.js',
    ],

    'rajaongkir' => [
        'api_key' => env('RAJAONGKIR_API_KEY', ''),
        'base_url' => env('RAJAONGKIR_BASE_URL', 'https://rajaongkir.komerce.id/api/v1'),
        'origin_city_id' => (int) env('RAJAONGKIR_ORIGIN_CITY_ID', 153),
        'origin_city_name' => 'Jakarta Selatan',
        'couriers' => ['jne', 'jnt', 'sicepat', 'anteraja', 'pos'],
    ],

    'cod' => [
        'enabled' => true,
        'fee' => (int) env('CYLERON_COD_FEE', 5000),
        'max_total' => (int) env('CYLERON_COD_MAX_TOTAL', 1500000),
    ],

    'manual_banks' => [
        [
            'bank' => 'BCA',
            'account_number' => '5240 8819 23',
            'account_name' => 'PT Cyleron Apparel Indonesia',
        ],
        [
            'bank' => 'BRI',
            'account_number' => '0341 0100 8821 509',
            'account_name' => 'PT Cyleron Apparel Indonesia',
        ],
        [
            'bank' => 'Mandiri',
            'account_number' => '124 000 9821 440',
            'account_name' => 'PT Cyleron Apparel Indonesia',
        ],
    ],

    'whatsapp' => [
        'driver' => env('WHATSAPP_DRIVER', 'log'),
        'api_url' => env('WHATSAPP_API_URL', ''),
        'api_token' => env('WHATSAPP_API_TOKEN', ''),
    ],

    'google' => [
        'client_id' => env('GOOGLE_CLIENT_ID', ''),
        'client_secret' => env('GOOGLE_CLIENT_SECRET', ''),
        'redirect_uri' => env('GOOGLE_REDIRECT_URI', ''),
    ],
];
