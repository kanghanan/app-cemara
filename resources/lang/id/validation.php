<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pesan Validasi Default
    |--------------------------------------------------------------------------
    |
    | Berikut adalah pesan error default untuk berbagai aturan validasi.
    | Kamu bebas menyesuaikan atau menambahkan sesuai kebutuhan aplikasi.
    |
    */

    'accepted'             => 'Kolom :attribute harus diterima.',
    'active_url'           => 'Kolom :attribute bukan URL yang valid.',
    'after'                => 'Kolom :attribute harus setelah tanggal :date.',
    'after_or_equal'       => 'Kolom :attribute harus setelah atau sama dengan :date.',
    'alpha'                => 'Kolom :attribute hanya boleh berisi huruf.',
    'alpha_dash'           => 'Kolom :attribute hanya boleh berisi huruf, angka, strip, dan garis bawah.',
    'alpha_num'            => 'Kolom :attribute hanya boleh berisi huruf dan angka.',
    'array'                => 'Kolom :attribute harus berupa array.',
    'before'               => 'Kolom :attribute harus sebelum tanggal :date.',
    'before_or_equal'      => 'Kolom :attribute harus sebelum atau sama dengan :date.',
    'between'              => [
        'numeric' => 'Kolom :attribute harus antara :min dan :max.',
        'file'    => 'Ukuran file :attribute harus antara :min dan :max kilobyte.',
        'string'  => 'Kolom :attribute harus antara :min dan :max karakter.',
        'array'   => 'Kolom :attribute harus memiliki antara :min dan :max item.',
    ],
    'boolean'              => 'Kolom :attribute harus bernilai true atau false.',
    'confirmed'            => 'Konfirmasi :attribute tidak cocok.',
    'date'                 => 'Kolom :attribute bukan tanggal yang valid.',
    'date_format'          => 'Format :attribute harus sesuai dengan format :format.',
    'different'            => 'Kolom :attribute dan :other harus berbeda.',
    'digits'               => 'Kolom :attribute harus :digits digit.',
    'digits_between'       => 'Kolom :attribute harus antara :min dan :max digit.',
    'dimensions'           => 'Ukuran gambar :attribute tidak valid.',
    'distinct'             => 'Kolom :attribute memiliki nilai duplikat.',
    'email'                => 'Kolom :attribute harus berupa alamat email yang valid.',
    'exists'               => 'Data :attribute tidak valid.',
    'file'                 => 'Kolom :attribute harus berupa file.',
    'filled'               => 'Kolom :attribute wajib diisi.',
    'image'                => 'File :attribute harus berupa gambar.',
    'in'                   => 'Kolom :attribute tidak valid.',
    'in_array'             => 'Kolom :attribute tidak terdapat dalam :other.',
    'integer'              => 'Kolom :attribute harus berupa angka bulat.',
    'ip'                   => 'Kolom :attribute harus berupa alamat IP yang valid.',
    'json'                 => 'Kolom :attribute harus berupa JSON yang valid.',
    'max'                  => [
        'numeric' => 'Kolom :attribute maksimal :max.',
        'file'    => 'Ukuran file :attribute maksimal :max kilobyte.',
        'string'  => 'Kolom :attribute maksimal :max karakter.',
        'array'   => 'Kolom :attribute maksimal berisi :max item.',
    ],
    'mimes'                => 'File :attribute harus bertipe: :values.',
    'mimetypes'            => 'File :attribute harus bertipe: :values.',
    'min'                  => [
        'numeric' => 'Kolom :attribute minimal :min.',
        'file'    => 'Ukuran file :attribute minimal :min kilobyte.',
        'string'  => 'Kolom :attribute minimal :min karakter.',
        'array'   => 'Minimal harus ada :min item.',
    ],
    'not_in'               => 'Kolom :attribute tidak valid.',
    'numeric'              => 'Kolom :attribute harus berupa angka.',
    'present'              => 'Kolom :attribute harus tersedia.',
    'regex'                => 'Format kolom :attribute tidak valid.',
    'required'             => 'Kolom :attribute wajib diisi.',
    'required_if'          => 'Kolom :attribute wajib diisi jika :other adalah :value.',
    'required_unless'      => 'Kolom :attribute wajib diisi kecuali :other ada di :values.',
    'required_with'        => 'Kolom :attribute wajib diisi jika :values tersedia.',
    'required_with_all'    => 'Kolom :attribute wajib diisi jika semua :values tersedia.',
    'required_without'     => 'Kolom :attribute wajib diisi jika :values tidak tersedia.',
    'required_without_all' => 'Kolom :attribute wajib diisi jika tidak ada satu pun dari :values tersedia.',
    'same'                 => 'Kolom :attribute dan :other harus sama.',
    'size'                 => [
        'numeric' => 'Kolom :attribute harus berukuran :size.',
        'file'    => 'Ukuran file :attribute harus :size kilobyte.',
        'string'  => 'Kolom :attribute harus :size karakter.',
        'array'   => 'Kolom :attribute harus berisi :size item.',
    ],
    'string'               => 'Kolom :attribute harus berupa teks.',
    'timezone'             => 'Kolom :attribute harus zona waktu yang valid.',
    'unique'               => 'Kolom :attribute sudah digunakan.',
    'uploaded'             => 'File :attribute gagal diunggah.',
    'url'                  => 'Format kolom :attribute tidak valid.',

    /*
    |--------------------------------------------------------------------------
    | Alias Nama Kolom
    |--------------------------------------------------------------------------
    |
    | Gunakan bagian ini untuk mengganti nama field agar lebih ramah pengguna.
    |
    */

    'attributes' => [
        'judul_rapat' => 'Judul Rapat',
        'tema_rapat' => 'Tema Rapat',
        'deskripsi' => 'Pendahuluan',
        'hari' => 'Hari',
        'tanggal' => 'Tanggal',
        'jam_mulai' => 'Jam Mulai',
        'jam_selesai' => 'Jam Selesai',
        'pemimpin_rapat' => 'Pemimpin Rapat',
        'peserta_rapat' => 'Peserta Rapat',
        'tempat_rapat' => 'Tempat Rapat',
        'jenis_rapat_id' => 'Jenis Rapat',
        'isi' => 'Isi Notulensi',
        'narasumber' => 'Narasumber',
        'rapat_id' => 'Rapat Terkait',
        'seksi_id' => 'Seksi/Gara',
        'nama_notulis' => 'Nama Notulis',
        'dokumentasi' => 'Dokumentasi',
        'dokumentasi.*' => 'Foto Dokumentasi',
    ],

];
