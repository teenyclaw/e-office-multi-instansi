# Struktur Tabel - E-Office Multi Instansi

Semua tabel tenant memiliki `instansi_id`, `created_at`, `updated_at`, dan `deleted_at` (soft delete) kecuali disebutkan lain.

## instansis
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| nama | string | Nama instansi |
| slug | string unique | Identifier URL |
| logo | string null | Path logo |
| alamat | text null | |
| telepon | string null | |
| email | string null | |
| website | string null | |
| kop_surat | longtext null | HTML kop surat |
| penomoran_format | string null | Pola nomor, mis. `{nomor}/{kode}/{instansi}/{bulan_romawi}/{tahun}` |
| theme_color | string default `#2563eb` | Warna tema |
| format_tanggal | string default `d F Y` | |
| is_active | boolean default true | |

## units
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| parent_id | FK null -> units | Hierarki |
| nama | string | |
| kode | string null | |
| level | int default 0 | |

## users
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK null | null = Super Admin global |
| unit_id | FK null | |
| name | string | |
| nip | string null | |
| jabatan | string null | |
| email | string unique | |
| password | string | |
| avatar | string null | |
| is_active | boolean default true | |
| email_verified_at | timestamp null | |

## kategori_surats
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| nama | string | |
| kode | string null | Kode untuk penomoran |
| tipe | enum(internal,eksternal,undangan,keputusan,tugas,lainnya) | |
| is_active | boolean default true | |

## template_surats
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| nama | string | |
| kop | longtext null | HTML kop |
| body | longtext null | Format isi (placeholder) |
| penomoran_format | string null | |
| footer | longtext null | |
| is_active | boolean default true | |

## surat_masuks
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| kategori_id | FK null | |
| nomor_agenda | string | Auto |
| nomor_surat | string | Nomor surat asli |
| asal_surat | string | |
| tanggal_surat | date | |
| tanggal_diterima | date | |
| perihal | string | |
| ringkasan | text null | |
| status | enum(baru,diproses,disposisi,selesai,arsip) default baru | |
| created_by | FK users | |

## surat_keluars
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| kategori_id | FK null | |
| template_id | FK null | |
| nomor_surat | string null | Auto saat finalisasi |
| tujuan | string | |
| perihal | string | |
| isi | longtext null | Draft HTML |
| status | enum(draft,review,ditandatangani,dikirim,arsip) default draft | |
| ttd_oleh | FK users null | Penandatangan |
| ditandatangani_at | timestamp null | |
| created_by | FK users | |

## surat_revisis
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| surat_keluar_id | FK | |
| versi | int | |
| konten | longtext | |
| catatan | string null | |
| created_by | FK users | |

(tidak pakai soft delete)

## disposisis
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| surat_masuk_id | FK | |
| parent_id | FK null -> disposisis | Rantai tindak lanjut |
| from_user_id | FK users | |
| to_user_id | FK users | |
| catatan | text null | |
| prioritas | enum(rendah,normal,tinggi,urgent) default normal | |
| deadline | date null | |
| status_tindak_lanjut | enum(menunggu,proses,selesai) default menunggu | |
| ditindaklanjuti_at | timestamp null | |

## lampirans (polymorphic)
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| lampirable_type | string | |
| lampirable_id | bigint | |
| nama_file | string | |
| path | string | |
| mime | string null | |
| size | int null | |

## nomor_counters
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK | |
| kategori_id | FK null | |
| tahun | int | |
| jenis | enum(masuk,keluar) | |
| last_number | int default 0 | |

Unique: (instansi_id, kategori_id, tahun, jenis). Tidak soft delete.

## settings
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| instansi_id | FK null | null = pengaturan aplikasi global |
| key | string | |
| value | text null | |

Unique: (instansi_id, key). Tidak soft delete.

## login_histories
| Kolom | Tipe | Keterangan |
|---|---|---|
| id | bigint PK | |
| user_id | FK | |
| ip_address | string null | |
| user_agent | string null | |
| login_at | timestamp | |
| logout_at | timestamp null | |

(tidak soft delete)

## Tabel paket
- `roles`, `permissions`, `model_has_roles`, `model_has_permissions`, `role_has_permissions` (Spatie, team_id = instansi).
- `activity_log` (Spatie Activitylog).
- `notifications` (Laravel).
- `personal_access_tokens` (Sanctum).
