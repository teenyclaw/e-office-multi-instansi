# Daftar Menu & Hak Akses - E-Office Multi Instansi

## Role
1. **Super Admin** - mengelola seluruh sistem & semua instansi.
2. **Admin Instansi** - mengelola satu instansi sepenuhnya.
3. **Pimpinan** - persetujuan, disposisi, tanda tangan.
4. **Sekretaris** - administrasi surat & disposisi.
5. **Staff** - menindaklanjuti disposisi sesuai unit.
6. **Operator** - input surat & arsip.

## Menu Sidebar per Role

| Menu | Super Admin | Admin Instansi | Pimpinan | Sekretaris | Staff | Operator |
|---|:--:|:--:|:--:|:--:|:--:|:--:|
| Dashboard | Y | Y | Y | Y | Y | Y |
| Surat Masuk | Y | Y | Y | Y | View | Y |
| Surat Keluar | Y | Y | Y | Y | View | Y |
| Disposisi | Y | Y | Y | Y | Y | - |
| Arsip Digital | Y | Y | Y | Y | Y | Y |
| Kategori Surat | Y | Y | - | Y | - | - |
| Template Surat | Y | Y | - | Y | - | - |
| Struktur Organisasi | Y | Y | View | - | - | - |
| Manajemen Pengguna | Y | Y | - | - | - | - |
| Laporan | Y | Y | Y | Y | - | - |
| Notifikasi | Y | Y | Y | Y | Y | Y |
| Pengaturan Instansi | Y | Y | - | - | - | - |
| **Instansi (global)** | Y | - | - | - | - | - |
| **Role & Permission** | Y | - | - | - | - | - |
| **Pengaturan Aplikasi** | Y | - | - | - | - | - |
| **Backup Database** | Y | - | - | - | - | - |

## Daftar Permission (Spatie)

Format: `modul.aksi`. Aksi umum: `view`, `create`, `update`, `delete`, `export`.

```
instansi.view, instansi.create, instansi.update, instansi.delete
user.view, user.create, user.update, user.delete, user.reset-password
role.view, role.manage
unit.view, unit.create, unit.update, unit.delete
kategori.view, kategori.create, kategori.update, kategori.delete
template.view, template.create, template.update, template.delete
surat-masuk.view, surat-masuk.create, surat-masuk.update, surat-masuk.delete
surat-keluar.view, surat-keluar.create, surat-keluar.update, surat-keluar.delete, surat-keluar.sign
disposisi.view, disposisi.create, disposisi.update, disposisi.follow-up
arsip.view, arsip.download
laporan.view, laporan.export
pengaturan.view, pengaturan.update
backup.manage
```

## Pemetaan Role -> Permission (default seeder)

- **Super Admin**: semua permission (via Gate::before bypass).
- **Admin Instansi**: semua kecuali `instansi.*` global, `role.manage` global, `backup.manage`. Boleh `pengaturan.*` instansinya.
- **Pimpinan**: `*.view`, `disposisi.create/update/follow-up`, `surat-keluar.sign`, `laporan.*`.
- **Sekretaris**: surat-masuk/keluar CRUD, disposisi CRUD, template, kategori view, arsip, laporan.
- **Staff**: `surat-*.view`, `disposisi.view/follow-up`, `arsip.view/download`.
- **Operator**: `surat-masuk.create/update`, `surat-keluar.create/update`, `arsip.*`.

> Catatan: permission per role dapat diubah lewat menu Role & Permission tanpa mengubah source code.
