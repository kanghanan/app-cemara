<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Nama Aplikasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini adalah nama aplikasi Anda, yang akan digunakan saat framework
    | perlu menampilkan nama aplikasi dalam notifikasi atau elemen UI lainnya.
    |
    */

    'name' => env('APP_NAME', 'Cemara'),

    /*
    |--------------------------------------------------------------------------
    | Lingkungan Aplikasi
    |--------------------------------------------------------------------------
    |
    | Nilai ini menentukan "environment" aplikasi Anda saat ini berjalan.
    | Biasanya diatur di file ".env" seperti: local, staging, atau production.
    |
    */

    'env' => env('APP_ENV', 'production'),

    /*
    |--------------------------------------------------------------------------
    | Mode Debug Aplikasi
    |--------------------------------------------------------------------------
    |
    | Jika mode debug aktif, maka error detail dan stack trace akan ditampilkan.
    | Jika nonaktif, hanya halaman error generik yang akan muncul.
    |
    */

    'debug' => (bool) env('APP_DEBUG', false),

    /*
    |--------------------------------------------------------------------------
    | URL Aplikasi
    |--------------------------------------------------------------------------
    |
    | URL ini digunakan oleh Artisan untuk membuat URL yang benar saat menjalankan
    | perintah CLI. Biasanya diatur ke root aplikasi Anda.
    |
    */

    'url' => env('APP_URL', 'http://localhost'),

    /*
    |--------------------------------------------------------------------------
    | Zona Waktu Aplikasi
    |--------------------------------------------------------------------------
    |
    | Zona waktu default untuk aplikasi Anda. Digunakan oleh fungsi date PHP.
    | Disarankan untuk ganti ke 'Asia/Jakarta' agar sesuai waktu lokal.
    |
    */

    'timezone' => 'Asia/Jakarta',

    /*
    |--------------------------------------------------------------------------
    | Bahasa Default Aplikasi
    |--------------------------------------------------------------------------
    |
    | Locale default yang digunakan oleh Laravel untuk terjemahan.
    | Ganti ke 'id' agar pesan error dan validasi tampil dalam Bahasa Indonesia.
    |
    */

    'locale' => env('APP_LOCALE', 'id'),

    /*
    |--------------------------------------------------------------------------
    | Bahasa Cadangan
    |--------------------------------------------------------------------------
    |
    | Jika terjemahan tidak ditemukan dalam locale utama, Laravel akan fallback
    | ke locale ini. Biasanya tetap 'en' (Bahasa Inggris).
    |
    */

    'fallback_locale' => env('APP_FALLBACK_LOCALE', 'en'),

    /*
    |--------------------------------------------------------------------------
    | Locale Faker
    |--------------------------------------------------------------------------
    |
    | Locale yang digunakan oleh library Faker untuk generate data dummy.
    | 'id_ID' akan menghasilkan nama dan alamat khas Indonesia.
    |
    */

    'faker_locale' => env('APP_FAKER_LOCALE', 'id_ID'),

    /*
    |--------------------------------------------------------------------------
    | Kunci Enkripsi
    |--------------------------------------------------------------------------
    |
    | Kunci ini digunakan oleh layanan enkripsi Laravel. Harus 32 karakter acak.
    | Pastikan sudah diatur di file .env sebelum deployment.
    |
    */

    'cipher' => 'AES-256-CBC',

    'key' => env('APP_KEY'),

    'previous_keys' => [
        ...array_filter(
            explode(',', (string) env('APP_PREVIOUS_KEYS', ''))
        ),
    ],

    /*
    |--------------------------------------------------------------------------
    | Driver Mode Maintenance
    |--------------------------------------------------------------------------
    |
    | Konfigurasi ini menentukan driver yang digunakan untuk mengatur status
    | maintenance mode Laravel. Driver 'cache' cocok untuk multi-server.
    |
    */

    'maintenance' => [
        'driver' => env('APP_MAINTENANCE_DRIVER', 'file'),
        'store' => env('APP_MAINTENANCE_STORE', 'database'),
    ],

];