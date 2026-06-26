<?php

return [
    /*
    | Daftar permission dikelompokkan per modul. Digunakan oleh seeder dan
    | halaman Role & Permission agar mudah dikustomisasi tanpa ubah kode inti.
    */
    'permissions' => [
        'Instansi' => ['instansi.view', 'instansi.create', 'instansi.update', 'instansi.delete'],
        'Pengguna' => ['user.view', 'user.create', 'user.update', 'user.delete', 'user.reset-password'],
        'Role' => ['role.view', 'role.manage'],
        'Unit' => ['unit.view', 'unit.create', 'unit.update', 'unit.delete'],
        'Kategori' => ['kategori.view', 'kategori.create', 'kategori.update', 'kategori.delete'],
        'Template' => ['template.view', 'template.create', 'template.update', 'template.delete'],
        'Surat Masuk' => ['surat-masuk.view', 'surat-masuk.create', 'surat-masuk.update', 'surat-masuk.delete'],
        'Surat Keluar' => ['surat-keluar.view', 'surat-keluar.create', 'surat-keluar.update', 'surat-keluar.delete', 'surat-keluar.sign'],
        'Disposisi' => ['disposisi.view', 'disposisi.create', 'disposisi.update', 'disposisi.follow-up'],
        'Arsip' => ['arsip.view', 'arsip.download'],
        'Laporan' => ['laporan.view', 'laporan.export'],
        'Pengaturan' => ['pengaturan.view', 'pengaturan.update'],
        'Backup' => ['backup.manage'],
    ],

    /*
    | Template default pemetaan role -> permission untuk tiap instansi baru.
    | "Super Admin" dikecualikan (otomatis bypass semua via Gate).
    */
    'roles' => [
        'Admin Instansi' => [
            'user.view', 'user.create', 'user.update', 'user.delete', 'user.reset-password',
            'role.view', 'role.manage',
            'unit.view', 'unit.create', 'unit.update', 'unit.delete',
            'kategori.view', 'kategori.create', 'kategori.update', 'kategori.delete',
            'template.view', 'template.create', 'template.update', 'template.delete',
            'surat-masuk.view', 'surat-masuk.create', 'surat-masuk.update', 'surat-masuk.delete',
            'surat-keluar.view', 'surat-keluar.create', 'surat-keluar.update', 'surat-keluar.delete', 'surat-keluar.sign',
            'disposisi.view', 'disposisi.create', 'disposisi.update', 'disposisi.follow-up',
            'arsip.view', 'arsip.download',
            'laporan.view', 'laporan.export',
            'pengaturan.view', 'pengaturan.update',
        ],
        'Pimpinan' => [
            'user.view',
            'unit.view',
            'kategori.view',
            'template.view',
            'surat-masuk.view',
            'surat-keluar.view', 'surat-keluar.sign',
            'disposisi.view', 'disposisi.create', 'disposisi.update', 'disposisi.follow-up',
            'arsip.view', 'arsip.download',
            'laporan.view', 'laporan.export',
        ],
        'Sekretaris' => [
            'kategori.view',
            'template.view', 'template.create', 'template.update',
            'surat-masuk.view', 'surat-masuk.create', 'surat-masuk.update', 'surat-masuk.delete',
            'surat-keluar.view', 'surat-keluar.create', 'surat-keluar.update', 'surat-keluar.delete',
            'disposisi.view', 'disposisi.create', 'disposisi.update', 'disposisi.follow-up',
            'arsip.view', 'arsip.download',
            'laporan.view', 'laporan.export',
        ],
        'Staff' => [
            'surat-masuk.view',
            'surat-keluar.view',
            'disposisi.view', 'disposisi.follow-up',
            'arsip.view', 'arsip.download',
        ],
        'Operator' => [
            'surat-masuk.view', 'surat-masuk.create', 'surat-masuk.update',
            'surat-keluar.view', 'surat-keluar.create', 'surat-keluar.update',
            'arsip.view', 'arsip.download',
        ],
    ],

    'instansi_roles' => ['Admin Instansi', 'Pimpinan', 'Sekretaris', 'Staff', 'Operator'],

    'kategori_default' => [
        ['nama' => 'Surat Internal', 'kode' => 'IN', 'tipe' => 'internal'],
        ['nama' => 'Surat Eksternal', 'kode' => 'EX', 'tipe' => 'eksternal'],
        ['nama' => 'Surat Undangan', 'kode' => 'UND', 'tipe' => 'undangan'],
        ['nama' => 'Surat Keputusan', 'kode' => 'KEP', 'tipe' => 'keputusan'],
        ['nama' => 'Surat Tugas', 'kode' => 'ST', 'tipe' => 'tugas'],
    ],
];
