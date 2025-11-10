<?php

return [
    [
        'label' => 'Dashboard',
        'icon' => 'bi-house-door',
        'route' => 'dashboard',
        'roles' => ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'],
    ],
    [
        'label' => 'Notulen',
        'icon' => 'bi-journal-text',
        'roles' => ['admin', 'sekretaris', 'notulis', 'seksi', 'pimpinan'],
        'submenu' => [
            [
                'label' => 'Buat Notulen Baru',
                'icon' => 'bi-plus-circle',
                'route' => 'notulen.create',
                'roles' => ['admin', 'sekretaris', 'notulis', 'seksi'],
            ],
            [
                'label' => 'Daftar Notulen',
                'icon' => 'bi-list-task',
                'route' => 'notulen.index',
                'roles' => ['admin', 'sekretaris', 'notulis', 'seksi', 'pimpinan'],
            ],
        ],
    ],
    [
        'label' => 'Manajemen Akses',
        'icon' => 'bi-people',
        'roles' => ['admin'],
        'submenu' => [
            [
                'label' => 'Tambah Pengguna',
                'icon' => 'bi-person-plus',
                'route' => 'admin.users.create',
                'roles' => ['admin'],
            ],
            [
                'label' => 'Daftar Pengguna',
                'icon' => 'bi-person-lines-fill',
                'route' => 'admin.users.index',
                'roles' => ['admin'],
            ],
            [
                'label' => 'Kelola Seksi/Gara',
                'icon' => 'bi-diagram-3',
                'route' => 'seksi.index',
                'roles' => ['admin'],
            ],
        ],
    ],
    [
        'label' => 'Manajemen Rapat',
        'icon' => 'bi-calendar-event',
        'roles' => ['admin', 'sekretaris', 'notulis', 'pimpinan', 'seksi', 'pegawai'],
        'submenu' => [
            [
                'label' => 'Jadwal Rapat',
                'icon' => 'bi-calendar-week',
                'route' => 'rapat.jadwal.index',
                'roles' => ['admin', 'sekretaris', 'notulis', 'pimpinan', 'seksi', 'pegawai'],
            ],
            [
                'label' => 'Jenis Rapat',
                'icon' => 'bi-tags',
                'route' => 'rapat.jenis',
                'roles' => ['admin', 'sekretaris', 'notulis'],
            ],
            [
                'label' => 'Statistik Rapat',
                'icon' => 'bi-bar-chart-line',
                'route' => 'rapat.statistik',
                'roles' => ['admin', 'sekretaris', 'notulis', 'pimpinan', 'seksi'],
            ],
        ],
    ],
    [
        'label' => 'Pengaturan',
        'icon' => 'bi-gear',
        'roles' => ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'],
        'submenu' => [
            [
                'label' => 'Lihat Profil',
                'icon' => 'bi-person-circle',
                'route' => 'profil',
                'roles' => ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'],
            ],
            [
                'label' => 'Ganti Password',
                'icon' => 'bi-key',
                'route' => 'password.change',
                'roles' => ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'],
            ],
            [
                'label' => 'Pengaturan Aplikasi',
                'icon' => 'bi-sliders',
                'route' => 'pengaturan',
                //'roles' => ['admin', 'pimpinan', 'sekretaris', 'notulis', 'seksi', 'pegawai'],
            ],
        ],
    ],
];
