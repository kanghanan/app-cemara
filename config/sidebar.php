<?php

return [
    [
        'label' => 'Dashboard',
        'icon' => 'bi-house-door',
        'route' => 'dashboard',
        'roles' => ['admin', 'sekretaris', 'notulis'],
    ],
    [
        'label' => 'Notulen',
        'icon' => 'bi-journal-text',
        'roles' => ['admin', 'sekretaris', 'notulis'],
        'submenu' => [
            [
                'label' => 'Daftar Notulen',
                'icon' => 'bi-list-task',
                'route' => 'notulen.index',
            ],
            [
                'label' => 'Buat Notulen Baru',
                'icon' => 'bi-plus-circle',
                'route' => 'notulen.create',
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
                'route' => 'user.create',
            ],
            [
                'label' => 'Ubah Hak Akses',
                'icon' => 'bi-person-lines-fill',
                'route' => 'user.index',
            ],
        ],
    ],
    [
        'label' => 'Manajemen Rapat',
        'icon' => 'bi-calendar-event',
        'roles' => ['admin', 'sekretaris', 'notulis'],
        'submenu' => [
            [
                'label' => 'Jadwal Rapat',
                'icon' => 'bi-calendar-week',
                'route' => 'rapat.jadwal',
            ],
            [
                'label' => 'Jenis Rapat',
                'icon' => 'bi-tags',
                'route' => 'rapat.jenis',
            ],
            [
                'label' => 'Statistik Rapat',
                'icon' => 'bi-bar-chart-line',
                'route' => 'rapat.statistik',
            ],
        ],
    ],
    [
        'label' => 'Pengaturan',
        'icon' => 'bi-gear',
        'roles' => ['admin', 'sekretaris', 'notulis'],
        'submenu' => [
            [
                'label' => 'Lihat Profil',
                'icon' => 'bi-person-circle',
                'route' => 'profil',
            ],
            [
                'label' => 'Pengaturan Aplikasi',
                'icon' => 'bi-sliders',
                'route' => 'pengaturan',
            ],
        ],
    ],
];