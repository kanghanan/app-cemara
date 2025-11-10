<?php

return [

    // Disk default yang digunakan Laravel untuk penyimpanan file
    'default' => env('FILESYSTEM_DISK', 'public'),

    'disks' => [

        // Disk lokal untuk penyimpanan internal (tidak bisa diakses publik)
        'local' => [
            'driver' => 'local',
            'root' => storage_path('app/private'),
            'serve' => true,
            'throw' => false,
            'report' => false,
        ],

        // Disk publik untuk menyimpan file yang bisa diakses lewat URL
        'public' => [
            'driver' => 'local',
            'root' => storage_path('app/public'),
            'url' => env('APP_URL') . '/storage', // URL akses file
            'visibility' => 'public',
            'throw' => false,
            'report' => false,
        ],

        // Disk S3 untuk penyimpanan cloud (jika pakai AWS)
        's3' => [
            'driver' => 's3',
            'key' => env('AWS_ACCESS_KEY_ID'),
            'secret' => env('AWS_SECRET_ACCESS_KEY'),
            'region' => env('AWS_DEFAULT_REGION'),
            'bucket' => env('AWS_BUCKET'),
            'url' => env('AWS_URL'),
            'endpoint' => env('AWS_ENDPOINT'),
            'use_path_style_endpoint' => env('AWS_USE_PATH_STYLE_ENDPOINT', false),
            'throw' => false,
            'report' => false,
        ],

    ],

    // Link simbolik agar folder storage bisa diakses dari publik
    'links' => [
        public_path('storage') => storage_path('app/public'),
    ],

];
