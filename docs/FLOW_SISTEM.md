# Flow Sistem - E-Office Multi Instansi

## 1. Alur Surat Masuk & Disposisi

```mermaid
flowchart TD
  A[Operator/Sekretaris catat Surat Masuk] --> B[Upload file PDF + isi metadata]
  B --> C[Nomor agenda otomatis]
  C --> D{Perlu disposisi?}
  D -- Tidak --> H[Status: selesai]
  D -- Ya --> E[Pimpinan kirim Disposisi ke user/unit]
  E --> F[Penerima menerima notifikasi]
  F --> G[Penerima tindak lanjut + catatan + update status]
  G --> I{Disposisi lanjutan?}
  I -- Ya --> E
  I -- Tidak --> J{Semua selesai?}
  J -- Belum --> G
  J -- Ya --> H
  H --> K[Diarsipkan ke Arsip Digital]
```

## 2. Alur Surat Keluar

```mermaid
flowchart TD
  A[Sekretaris/Operator buat draft] --> B[Pilih template + kategori]
  B --> C[Tulis isi surat / pakai placeholder]
  C --> D[Simpan -> status draft]
  D --> E{Revisi?}
  E -- Ya --> F[Simpan revisi baru -> riwayat versi]
  F --> E
  E -- Tidak --> G[Ajukan review -> status review]
  G --> H[Pimpinan tinjau & tanda tangan]
  H --> I[Generate nomor surat otomatis -> status ditandatangani]
  I --> J[Cetak / Export PDF]
  J --> K[Status dikirim -> arsip]
```

## 3. Alur Penomoran Otomatis

```mermaid
flowchart LR
  A[Request nomor] --> B[Ambil NomorCounter by instansi+kategori+tahun+jenis]
  B --> C{Ada?}
  C -- Tidak --> D[Buat counter baru last_number=0]
  C -- Ya --> E[Pakai counter]
  D --> F[increment dalam transaksi lockForUpdate]
  E --> F
  F --> G[Format pakai penomoran_format instansi]
  G --> H[Kembalikan nomor jadi]
```

Format default: `{nomor}/{kode_kategori}/{slug_instansi}/{bulan_romawi}/{tahun}`.

## 4. Alur Multi-Tenancy (Request Lifecycle)

```mermaid
flowchart LR
  A[User login] --> B[Middleware SetInstansi]
  B --> C{Super Admin?}
  C -- Ya --> D[Akses lintas instansi]
  C -- Tidak --> E[Set current instansi_id dari user]
  E --> F[Global Scope filter semua query by instansi_id]
  F --> G[Auto isi instansi_id saat create]
```

## 5. Alur Autentikasi & Keamanan
1. Login (Breeze) -> catat `login_histories` (IP, user agent, waktu).
2. Cek `is_active`; jika nonaktif tolak login.
3. Middleware permission (Spatie) cek hak akses per route.
4. Semua aksi penting dicatat Activity Log (audit trail).
5. CSRF aktif untuk semua form; API pakai token Sanctum.

## 6. Alur Notifikasi
- Disposisi baru -> notifikasi ke penerima.
- Surat masuk baru -> notifikasi ke pimpinan/sekretaris.
- Deadline mendekat -> reminder (scheduler harian).
- Tampil di bell dropdown + halaman notifikasi.
