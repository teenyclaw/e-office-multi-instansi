# ERD - E-Office Multi Instansi

Dokumen ini menjelaskan Entity Relationship Diagram (ERD) aplikasi E-Office.
Arsitektur multi-tenancy menggunakan **shared database**: setiap tabel milik tenant
memiliki kolom `instansi_id` yang difilter otomatis lewat Global Scope.

## Diagram

```mermaid
erDiagram
  INSTANSI ||--o{ USER : memiliki
  INSTANSI ||--o{ UNIT : memiliki
  INSTANSI ||--o{ KATEGORI_SURAT : memiliki
  INSTANSI ||--o{ TEMPLATE_SURAT : memiliki
  INSTANSI ||--o{ SURAT_MASUK : memiliki
  INSTANSI ||--o{ SURAT_KELUAR : memiliki
  INSTANSI ||--o{ DISPOSISI : memiliki
  INSTANSI ||--o{ NOMOR_COUNTER : memiliki
  INSTANSI ||--o{ SETTING : memiliki

  UNIT ||--o{ UNIT : parent
  UNIT ||--o{ USER : menaungi

  USER ||--o{ SURAT_MASUK : "input (created_by)"
  USER ||--o{ SURAT_KELUAR : "input (created_by)"
  USER ||--o{ DISPOSISI : "pengirim (from_user_id)"
  USER ||--o{ DISPOSISI : "penerima (to_user_id)"
  USER ||--o{ LOGIN_HISTORY : log
  USER ||--o{ SURAT_REVISI : membuat

  KATEGORI_SURAT ||--o{ SURAT_MASUK : klasifikasi
  KATEGORI_SURAT ||--o{ SURAT_KELUAR : klasifikasi
  KATEGORI_SURAT ||--o{ NOMOR_COUNTER : penomoran

  TEMPLATE_SURAT ||--o{ SURAT_KELUAR : memakai

  SURAT_MASUK ||--o{ DISPOSISI : memicu
  DISPOSISI ||--o{ DISPOSISI : tindak_lanjut

  SURAT_KELUAR ||--o{ SURAT_REVISI : riwayat
  SURAT_MASUK ||--o{ LAMPIRAN : "file (polymorphic)"
  SURAT_KELUAR ||--o{ LAMPIRAN : "file (polymorphic)"

  ROLE ||--o{ USER : "via model_has_roles"
  ROLE ||--o{ PERMISSION : "via role_has_permissions"
```

## Penjelasan Relasi

| Relasi | Tipe | Keterangan |
|---|---|---|
| Instansi -> User | 1 - N | Tiap user milik satu instansi (kecuali Super Admin = null). |
| Instansi -> Unit | 1 - N | Struktur organisasi per instansi. |
| Unit -> Unit | 1 - N | Self-reference (`parent_id`) untuk hierarki organisasi. |
| Unit -> User | 1 - N | User ditempatkan di sebuah unit. |
| Instansi -> KategoriSurat | 1 - N | Kategori surat dapat dikustom tiap instansi. |
| Instansi -> TemplateSurat | 1 - N | Template kop/format/footer per instansi. |
| KategoriSurat -> SuratMasuk/Keluar | 1 - N | Klasifikasi surat. |
| TemplateSurat -> SuratKeluar | 1 - N | Surat keluar dapat memakai template. |
| SuratMasuk -> Disposisi | 1 - N | Satu surat masuk bisa banyak disposisi. |
| Disposisi -> Disposisi | 1 - N | `parent_id` untuk rantai tindak lanjut. |
| User -> Disposisi | 1 - N | `from_user_id` (pengirim) & `to_user_id` (penerima). |
| SuratKeluar -> SuratRevisi | 1 - N | Riwayat revisi draft surat keluar. |
| Surat* -> Lampiran | 1 - N (polymorphic) | Lampiran file untuk surat masuk & keluar. |
| Instansi -> NomorCounter | 1 - N | Penomoran otomatis terpisah per instansi/kategori/tahun. |
| Instansi -> Setting | 1 - N | Pengaturan per instansi (instansi_id null = app-level). |
| User -> LoginHistory | 1 - N | Riwayat login (keamanan). |

## Tabel bawaan Laravel & paket
- `users`, `password_reset_tokens`, `sessions`
- Spatie Permission: `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (mendukung kolom `team_id` = instansi)
- Spatie Activitylog: `activity_log` (audit trail)
- Laravel Notifications: `notifications`
- Sanctum: `personal_access_tokens`
