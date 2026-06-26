# E-Office Multi-Instansi (Laravel 12)

Aplikasi web **E-Office** (Sistem Informasi Surat Menyurat) yang **multi-instansi, fleksibel, dan dapat dikustomisasi**. Satu aplikasi dapat dipakai banyak instansi (desa, kelurahan, sekolah, organisasi, instansi pemerintah) dengan nama, logo, struktur organisasi, jenis surat, format penomoran, dan alur disposisi yang dapat diatur tanpa mengubah kode.

## Daftar Isi

- [Fitur Utama](#fitur-utama)
- [Teknologi](#teknologi)
- [Arsitektur](#arsitektur)
- [Kebutuhan Sistem](#kebutuhan-sistem)
- [Instalasi](#instalasi)
- [Akun Demo](#akun-demo)
- [Cara Kustomisasi Instansi](#cara-kustomisasi-instansi)
- [REST API](#rest-api)
- [Testing](#testing)
- [Dokumentasi Desain](#dokumentasi-desain)
- [Struktur Folder Penting](#struktur-folder-penting)

## Fitur Utama

- **Multi-Instansi (multi-tenancy)** — data tiap instansi terpisah otomatis lewat `instansi_id` + global scope. Super Admin dapat berpindah/melihat lintas instansi.
- **Manajemen Hak Akses** — Super Admin, Admin Instansi, Pimpinan, Sekretaris, Staff, Operator. Role & permission dapat dikonfigurasi (Spatie Permission, mode *teams* per-instansi).
- **Surat Masuk** — pencatatan, kategori, upload file PDF, status, pelacakan, disposisi.
- **Disposisi** — berantai, catatan, prioritas, deadline, riwayat, tindak lanjut.
- **Surat Keluar** — penomoran otomatis, draft, revisi (versi), tanda tangan, cetak PDF.
- **Kategori & Template Surat** — kop, body, footer, dan format penomoran yang dapat dikustomisasi.
- **Arsip Digital** — pencarian cepat + filter tahun/kategori/status, download, riwayat.
- **Dashboard** — kartu statistik, grafik bulanan (Chart.js), aktivitas terbaru.
- **Notifikasi** — disposisi baru, surat baru, pengingat deadline (bell dropdown + database).
- **Laporan** — surat masuk/keluar, disposisi, pengguna; export **PDF** & **Excel**.
- **Pengaturan Sistem** — nama, logo, tema, format tanggal, format penomoran, backup database.
- **Keamanan** — CSRF, Activity Log/Audit Trail, Login History, Permission Middleware, Policy.
- **REST API** — Laravel Sanctum + API Resource.
- **UI Modern** — Tailwind, sidebar collapsible, dark mode, stat card, modal, breadcrumb (Alpine.js).

## Teknologi

| Komponen | Teknologi |
| --- | --- |
| Backend | Laravel 12 |
| Frontend | Blade + Tailwind CSS + Alpine.js |
| Database | MySQL |
| Auth | Laravel Breeze |
| Permission | spatie/laravel-permission (mode teams) |
| Audit | spatie/laravel-activitylog |
| API Token | Laravel Sanctum |
| Export PDF | barryvdh/laravel-dompdf |
| Export Excel | maatwebsite/excel |

## Arsitektur

- **Shared-database multi-tenancy**: setiap tabel tenant punya kolom `instansi_id`. Filter otomatis lewat trait `BelongsToInstansi` + `InstansiScope` (global scope) dan terisi otomatis saat create. Konteks tenant diatur middleware `SetInstansi` dan support class `App\Support\Tenant`.
- **Service–Repository pattern**: Controller tipis → `Service` (logika bisnis) → `Repository` (akses data). Validasi via `Form Request`, response API via `API Resource`, otorisasi via `Policy`.
- **Super Admin** diidentifikasi dari `instansi_id = null` dan melewati semua gate via `Gate::before`.

## Kebutuhan Sistem

- PHP >= 8.2
- Composer
- Node.js & NPM
- MySQL 5.7+/8.0 (atau MariaDB)
- Ekstensi PHP umum Laravel (pdo_mysql, mbstring, openssl, dll.)

## Instalasi

```bash
# 1. Install dependency PHP
composer install

# 2. Install dependency front-end
npm install

# 3. Salin file environment
cp .env.example .env   # Windows: copy .env.example .env

# 4. Generate application key
php artisan key:generate
```

Atur koneksi database di `.env`:

```env
APP_NAME="E-Office"
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=e_office
DB_USERNAME=root
DB_PASSWORD=
```

Buat database `e_office` (dan `e_office_test` jika ingin menjalankan test), lalu jalankan:

```bash
# 5. Migrasi + seed data demo (role, permission, instansi & user demo)
php artisan migrate:fresh --seed

# 6. Symlink storage untuk file upload (logo, lampiran)
php artisan storage:link

# 7. Build aset front-end
npm run build      # atau: npm run dev (mode pengembangan)

# 8. Jalankan aplikasi
php artisan serve
```

Buka `http://127.0.0.1:8000` dan login memakai salah satu akun demo di bawah.

> **Pengingat deadline**: jadwalkan scheduler agar notifikasi deadline terkirim:
> ```bash
> php artisan schedule:work
> ```

## Akun Demo

Semua akun memakai password: **`password`**

### Super Admin (lintas instansi)

| Email | Role |
| --- | --- |
| `superadmin@eoffice.test` | Super Admin |

### Instansi 1 — Kantor Desa Sukamaju (`desa-sukamaju`)

| Email | Role |
| --- | --- |
| `admin-instansi@desa-sukamaju.test` | Admin Instansi |
| `pimpinan@desa-sukamaju.test` | Pimpinan |
| `sekretaris@desa-sukamaju.test` | Sekretaris |
| `staff@desa-sukamaju.test` | Staff |
| `operator@desa-sukamaju.test` | Operator |

### Instansi 2 — SMA Negeri 1 Harapan (`sman1-harapan`)

| Email | Role |
| --- | --- |
| `admin-instansi@sman1-harapan.test` | Admin Instansi |
| `pimpinan@sman1-harapan.test` | Pimpinan |
| `sekretaris@sman1-harapan.test` | Sekretaris |
| `staff@sman1-harapan.test` | Staff |
| `operator@sman1-harapan.test` | Operator |

## Cara Kustomisasi Instansi

Semua kustomisasi dilakukan **tanpa mengubah kode**:

1. **Tambah / kelola instansi** (Super Admin)
   Menu **Instansi** → tambah baru. Saat instansi dibuat, sistem otomatis menyiapkan role default, kategori default, dan satu template surat (lihat `App\Services\InstansiProvisioner`).

2. **Identitas instansi** (Admin Instansi)
   Menu **Pengaturan → Instansi**: ubah nama, logo, alamat, telepon, email, website, kop surat, warna tema, dan format tanggal.

3. **Struktur organisasi**
   Menu **Struktur Organisasi**: buat unit bertingkat (`parent_id`) sesuai kebutuhan instansi.

4. **Jenis / kategori surat**
   Menu **Kategori**: tambah kategori dengan kode unik dan tipe (internal/eksternal/undangan/keputusan/tugas/custom).

5. **Template & kop surat**
   Menu **Template**: atur kop (HTML), body, footer, dan format penomoran khusus template.

6. **Format penomoran otomatis**
   Diatur per-instansi (field `penomoran_format`) atau per-template. Token yang tersedia:

   | Token | Arti | Contoh |
   | --- | --- | --- |
   | `{nomor}` | nomor urut 3 digit | `001` |
   | `{nomor_polos}` | nomor urut tanpa padding | `1` |
   | `{kode}` | kode kategori surat | `UND` |
   | `{instansi}` | slug instansi (huruf besar) | `DESA-SUKAMAJU` |
   | `{bulan}` | bulan 2 digit | `06` |
   | `{bulan_romawi}` | bulan angka romawi | `VI` |
   | `{tahun}` | tahun | `2026` |

   Contoh format: `{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}` → `001/UND/DESA-SUKAMAJU/VI/2026`.
   Counter penomoran **terpisah per instansi, kategori, jenis (masuk/keluar), dan tahun**, serta aman terhadap race condition (row lock).

7. **Role & permission**
   Menu **Role & Permission** (Admin Instansi): buat role baru / atur izin per role, di-scope ke instansi aktif. Daftar permission default ada di `config/eoffice.php`.

8. **Pengaturan aplikasi global** (Super Admin)
   Menu **Pengaturan Aplikasi**: nama & logo aplikasi, tema default, dll.

## REST API

Autentikasi memakai **Sanctum**. Dapatkan token via login, lalu kirim header `Authorization: Bearer <token>`.

```http
POST /api/login          # { email, password } -> token
GET  /api/me             # info user + instansi
POST /api/logout

GET  /api/dashboard      # statistik dashboard
GET  /api/surat-masuk    # CRUD surat masuk
GET  /api/surat-keluar   # CRUD surat keluar (+ POST /{id}/tandatangani)
GET  /api/disposisi      # CRUD disposisi (+ POST /{id}/tindak-lanjut)
```

Konteks instansi pada API otomatis mengikuti instansi user yang login (middleware `SetInstansi`).

## Testing

Buat database `e_office_test` terlebih dahulu (konfigurasi ada di `phpunit.xml`), lalu:

```bash
php artisan test
```

Cakupan test antara lain: penomoran otomatis & terpisah per instansi, scoping multi-tenancy, alur disposisi, dan otorisasi role.

## Dokumentasi Desain

Dokumen desain tersedia di folder `docs/`:

- `docs/ERD.md` — Entity Relationship Diagram (Mermaid) + penjelasan relasi.
- `docs/STRUKTUR_TABEL.md` — detail kolom tiap tabel.
- `docs/FLOW_SISTEM.md` — alur surat masuk, surat keluar, disposisi, penomoran.
- `docs/DAFTAR_MENU.md` — daftar menu per role + matriks permission.

## Struktur Folder Penting

```
app/
  Http/Controllers/        # Controller web & Api/
  Http/Requests/           # Form Request validation
  Http/Resources/          # API Resource
  Http/Middleware/         # SetInstansi, EnsureSuperAdmin, EnsureUserActive
  Models/                  # Model + trait BelongsToInstansi & scope
  Policies/                # Otorisasi per model
  Repositories/            # Service-Repository (akses data)
  Services/                # Logika bisnis (Nomor, SuratMasuk, Disposisi, dll.)
  Support/Tenant.php       # Konteks tenant aktif
config/eoffice.php         # Definisi permission, role default, kategori default
database/                  # migrations, factories, seeders
docs/                      # Dokumen desain
resources/views/           # Blade (layout admin, komponen, modul)
routes/web.php, api.php     # Routing
tests/                     # Unit & Feature test
```
