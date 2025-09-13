<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pengaturan Umum
    |--------------------------------------------------------------------------
    |
    | Berisi berbagai pengaturan dasar untuk DOMPDF.
    |
    */
    'show_warnings' => false,   // Nonaktifkan peringatan (warnings)

    'public_path' => null,      // Tentukan path publik (public path)

    /*
     * Matikan ini jika simbol € dan £ tidak muncul.
     */
    'convert_entities' => true,

    'options' => [

        /**
         * Direktori tempat menyimpan font custom. Harus bisa ditulis.
         * Disarankan gunakan resources/fonts agar mudah dikelola.
         */
        'font_dir' => resource_path('fonts'),

        /**
         * Direktori untuk cache font. Bisa sama dengan 'font_dir'.
         */
        'font_cache' => storage_path('fonts'),

        /**
         * Direktori untuk file sementara. Harus bisa ditulis.
         */
        'temp_dir' => sys_get_temp_dir(),

        /**
         * Jalur dasar untuk keamanan. Mencegah akses ke file sistem.
         */
        'chroot' => realpath(base_path()),

        /**
         * Daftar protokol yang diizinkan, seperti 'http' dan 'https'.
         */
        'allowed_protocols' => [
            'data://' => ['rules' => []],
            'file://' => ['rules' => []],
            'http://' => ['rules' => []],
            'https://' => ['rules' => []],
        ],

        /**
         * Validasi jalur untuk file log dan file sementara.
         */
        'artifactPathValidation' => null,

        /**
         * File untuk menyimpan log.
         */
        'log_output_file' => null,

        /**
         * Aktifkan subsetting font untuk mengurangi ukuran file.
         */
        'enable_font_subsetting' => false,

        /**
         * Backend untuk merender PDF. 'CPDF' adalah bawaan.
         */
        'pdf_backend' => 'CPDF',

        /**
         * Jenis media default, seperti 'screen' atau 'print'.
         */
        'default_media_type' => 'screen',

        /**
         * Ukuran kertas default, contohnya 'a4'.
         */
        'default_paper_size' => 'a4',

        /**
         * Orientasi kertas: 'portrait' (tegak) atau 'landscape' (mendatar).
         */
        'default_paper_orientation' => 'portrait',

        /**
         * Font default yang digunakan jika tidak ditentukan di view.
         * Pastikan file tahoma.ttf tersedia di resources/fonts.
         */
        'default_font' => 'tahoma',

        /**
         * Resolusi gambar dan font, biasanya 96.
         */
        'dpi' => 96,

        /**
         * Aktifkan PHP tersemat. **Berisiko jika sumber tidak tepercaya.**
         */
        'enable_php' => false,

        /**
         * Aktifkan JavaScript yang akan dimasukkan ke PDF.
         */
        'enable_javascript' => true,

        /**
         * Aktifkan akses ke gambar atau CSS dari internet. **Berisiko.**
         */
        'enable_remote' => false,

        /**
         * Daftar host yang diizinkan untuk diakses secara remote.
         */
        'allowed_remote_hosts' => null,

        /**
         * Rasio tinggi font agar terlihat lebih baik.
         */
        'font_height_ratio' => 1.1,

        /**
         * Aktifkan parser HTML5. Fitur ini selalu aktif di versi terbaru.
         */
        'enable_html5_parser' => true,
    ],

];