# SIRELAB — Sistem Informasi Reservasi dan Penggunaan Laboratorium Berbasis Web

Proyek UTS Pengembangan Web (IT23310) — Universitas Mega Buana Palopo.
Stack: Laravel 11/12 · MySQL/MariaDB · Postman · Git/GitHub.

Repositori ini berisi **kode aplikasi (overlay)**: migration, model, controller, request, middleware, route, seeder, view, dan Postman Collection. Folder inti Laravel (`vendor`, `artisan`, `config`, dst.) dibuat oleh Composer.

## Cara setup
```bash
# 1. Buat proyek Laravel baru
composer create-project laravel/laravel sirelab
cd sirelab

# 2. Salin isi folder overlay ini ke dalam proyek (timpa file yang sama)
#    app/  bootstrap/app.php  database/  resources/views/  routes/  postman/  docs/

# 3. Konfigurasi database di .env (lihat .env.example)
#    DB_CONNECTION=mysql  DB_DATABASE=sirelab  DB_USERNAME=root  DB_PASSWORD=

# 4. Migrasi + seeder, lalu jalankan
php artisan key:generate
php artisan migrate:fresh --seed
php artisan serve
```
Hapus `tests/Feature/ExampleTest.php` bawaan (ia mengharapkan `/` berstatus 200).

## Akun uji (dummy) — password `password123`
| Role | Email |
|---|---|
| admin | admin@sirelab.test |
| mahasiswa | mhs1@sirelab.test, mhs2@sirelab.test |

## Fitur
- Registrasi (role otomatis `mahasiswa`), login/logout, password di-hash (cast `hashed`), akun admin via seeder
- RBAC 2 role (`admin`, `mahasiswa`) lewat middleware `role:` di sisi server
- CSRF pada form web (login, registrasi, logout). Endpoint `/api/*` dikecualikan agar bisa diuji di Postman; autentikasi token API menyusul di UAS (Sanctum)
- CRUD penuh: laboratories, schedules, reservations (batal = status `cancelled`)
- Aturan bisnis: anti-bentrok jadwal, persetujuan/penolakan admin, validasi stok peralatan, pencatatan penggunaan (`usage_logs`) hanya untuk reservasi yang disetujui, penyelesaian mengubah status menjadi `completed`

## Endpoint API (22 kombinasi method + URI)
| Method | URI | Akses |
|---|---|---|
| POST | /api/register, /api/login | publik |
| POST | /api/logout | login |
| GET | /api/me | login |
| GET | /api/laboratories, /api/laboratories/{id} | login |
| POST / PUT / DELETE | /api/laboratories, /api/laboratories/{id} | admin |
| GET | /api/schedules, /api/schedules/{id} | login |
| POST / PUT / DELETE | /api/schedules, /api/schedules/{id} | admin |
| GET | /api/equipment | login |
| GET / POST | /api/reservations | login (mahasiswa: milik sendiri) |
| GET / DELETE | /api/reservations/{id} | pemilik / admin |
| PATCH | /api/reservations/{id}/approve, /reject | admin |
| GET / POST | /api/usage-logs | login |
| PATCH | /api/usage-logs/{id}/finish | pemilik / admin |

Status code: 200/201/204 sukses · 401 belum login · 403 tanpa izin · 404 tidak ditemukan · 409 konflik aturan bisnis · 422 validasi gagal.

## Pengujian
Impor `postman/SIRELAB.postman_collection.json`, atur `base_url` (default `http://127.0.0.1:8000`), lalu jalankan dengan **Collection Runner** berurutan setelah `php artisan migrate:fresh --seed`. Berisi 44 request (sukses dan gagal) beserta assertion status.

## Pembagian tugas
| Anggota | Tanggung jawab |
|---|---|
| Muh. Juanda Asrul | Database: ERD, migration, seeder, relasi |
| Saskiyah | Back-end master data (laboratories, schedules, equipment) |
| Zalzabila | Back-end proses bisnis (reservations, usage_logs) |
| Rijal | Keamanan dan validasi (auth, RBAC, Form Request) |
| Nuril Aqila Aswan | API, pengujian Postman, dokumentasi |

Dokumen lain: `docs/ERD.md`, `docs/LOGBOOK.md`, `docs/PENGGUNAAN_AI.md`. Tag rilis UTS: `uts-v1.0`.
