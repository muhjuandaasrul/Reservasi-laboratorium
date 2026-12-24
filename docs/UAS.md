# UAS SIRELAB

## Aturan
Reservasi memilih slot jadwal. Jadwal pada lab dan tanggal yang sama bentrok bila mulai_baru < selesai_lama dan selesai_baru > mulai_lama (409). Jam selesai <= jam mulai ditolak (422).

## API
Token Laravel Sanctum. Login/registrasi mengembalikan `token`; kirim `Authorization: Bearer <token>`.

## Lembar uji (isi hasil aktual dari URL final)
| ID | Skenario | Harapan | Aktual | Status |
|---|---|---|---|---|
| U01 | Ajukan slot kosong | 201 pending | | |
| U02 | Ajukan slot yang sudah disetujui | 409 | | |
| U03 | Admin buat jadwal 11.00-10.00 | 422 | | |
| U04 | API tanpa token | 401 | | |
| U05 | Mahasiswa menyetujui | 403 | | |
| U06 | Admin menyetujui, muat ulang | approved | | |
| U07 | Cari nomor tidak ada | kosong | | |
| U08 | Ajukan dari ponsel | tersimpan | | |

## Diisi kelompok
Identitas/NIM, ERD (docs/ERD.md), tangkapan layar, kinerja sebelum/sesudah, uji pengguna (P01), URL, versi rilis, kontribusi tiap anggota, keterbatasan.

## Deployment
Server PHP 8.2+ dan MySQL: `composer install --no-dev`, salin `.env` (APP_ENV=production, APP_DEBUG=false, DB_*), `php artisan key:generate`, `php artisan migrate --seed`; arahkan document root ke `public/`. Gunakan hanya data fiktif dan ganti password akun uji.

## Kebutuhan pengguna
- Sebagai mahasiswa, saya perlu mengajukan slot lab dan melihat statusnya agar praktikum terjadwal.
- Sebagai admin (petugas), saya perlu menyetujui atau menolak pengajuan agar lab tidak dipakai ganda.

## Masukan, proses, keluaran (slot 08.00-10.00 sudah ada)
| Masukan | Proses | Keluaran |
|---|---|---|
| Admin buat slot 09.00-11.00 | beririsan | 409 |
| Admin buat slot 10.00-11.00 | berurutan, tidak beririsan | 201 |
| Admin buat slot 11.00-10.00 | urutan jam salah | 422 |
| Mahasiswa pilih slot yang sudah disetujui | cek status slot | 409 |

## Alur dan arsitektur
```mermaid
flowchart LR
  M[Mahasiswa ajukan] --> P[pending] --> A{Admin}
  A -->|setujui| S[approved] --> U[pakai] --> C[completed]
  A -->|tolak + alasan| R[rejected]
  P -->|batalkan| X[cancelled]
```
Browser (Fetch) -> REST API Laravel (Sanctum, role) -> Eloquent -> MySQL. ERD: [ERD.md](ERD.md).

## Panduan pengguna
- Mahasiswa: daftar/masuk, pilih jadwal, isi keperluan dan alat, Ajukan. Pantau status; jika disetujui tekan Mulai pakai lalu Selesai pakai.
- Admin: kelola lab, peralatan, dan jadwal; Setujui atau Tolak dengan alasan.

## Catatan debugging (dikerjakan dengan bantuan AI)
Gejala: tes CRUD peralatan menerima 403, harapan 201. Penyebab (dugaan): sesi autentikasi akun pertama terbawa dalam satu tes. Lokasi: tests/Feature/ReservationTest.php. Perubahan: tes mahasiswa dan admin dipisah. Uji ulang: lulus.

## Kinerja (pertemuan 15, diisi kelompok)
| Halaman/endpoint | Cara ukur | Sebelum | Perbaikan | Sesudah |
|---|---|---|---|---|
| | | | | |
