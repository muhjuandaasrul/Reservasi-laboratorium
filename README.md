# SIRELAB — Sistem Informasi Reservasi dan Penggunaan Laboratorium Berbasis Web

Proyek UAS Pengembangan Web (IT23310) — Universitas Mega Buana Palopo.
Stack: Laravel 12 · PHP 8.2+ · MySQL/MariaDB · Sanctum · Bootstrap 5.3.

## Cara setup
```bash
git clone https://github.com/muhjuandaasrul/Reservasi-laboratorium.git
cd Reservasi-laboratorium
composer install
cp .env.example .env        # PowerShell: Copy-Item .env.example .env
# atur DB_DATABASE, DB_USERNAME, DB_PASSWORD lalu buat database-nya
php artisan key:generate
php artisan migrate --seed
php artisan serve           # buka http://127.0.0.1:8000
php artisan test            # unit dan feature test
```

## Akun uji (dummy)
admin@sirelab.test (admin), mhs1@sirelab.test dan mhs2@sirelab.test (mahasiswa). Kata sandi dibagikan secara privat (lihat database/seeders untuk lingkungan lokal).

## Dokumen
[Laporan UAS dan lembar uji](docs/UAS.md) · [Kontrak API](docs/API.md) · [ERD](docs/ERD.md) · [Logbook](docs/LOGBOOK.md) · [Penggunaan AI](docs/PENGGUNAAN_AI.md)

## Fitur
- Login token (Sanctum), dua peran (admin, mahasiswa) diperiksa di server
- CRUD laboratorium, jadwal, peralatan; reservasi, persetujuan, penggunaan, rekap
- Jadwal bentrok ditolak (409), isian salah (422)

## Pengujian API
Impor `postman/SIRELAB.postman_collection.json`, atur `base_url`, jalankan berurutan setelah `php artisan migrate:fresh --seed`.

## Pembagian tugas
| Anggota | Tanggung jawab |
|---|---|
| Muh. Juanda Asrul | Database: ERD, migration, seeder, relasi |
| Saskiyah | Back-end master data (laboratories, schedules, equipment) |
| Zalzabila | Back-end proses bisnis (reservations, usage_logs) |
| Rijal | Keamanan dan validasi (auth, RBAC, Form Request) |
| Nuril Aqila Aswan | API, pengujian Postman, dokumentasi |

Tag rilis UTS: `uts-v1.0`.

