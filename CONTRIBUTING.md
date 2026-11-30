# Panduan Kontribusi TIM SIRELAB

## Pembagian Tugas & Branch

Setiap anggota bekerja di branch masing-masing, lalu merge ke `develop` via Pull Request.

| Anggota | Branch | Tanggung Jawab | File/Folder yang Dikerjakan |
|---|---|---|---|
| **Muh. Juanda Asrul** | `feature/database` | Database: ERD, migration, seeder, relasi model | `database/migrations/*`, `database/seeders/*`, `database/factories/*`, `app/Models/*`, `docs/ERD.md` |
| **Saskiyah** | `feature/master-data` | Back-end master data | `app/Http/Controllers/Api/LaboratoryController.php`, `app/Http/Controllers/Api/ScheduleController.php`, `app/Http/Controllers/Api/EquipmentController.php`, `app/Http/Requests/LaboratoryRequest.php`, `app/Http/Requests/ScheduleRequest.php` |
| **Zalzabila** | `feature/proses-bisnis` | Back-end proses bisnis | `app/Http/Controllers/Api/ReservationController.php`, `app/Http/Controllers/Api/UsageLogController.php`, `app/Http/Requests/ReservationRequest.php` |
| **Rijal** | `feature/keamanan` | Keamanan dan validasi | `app/Http/Controllers/Auth/AuthController.php`, `app/Http/Middleware/*`, `app/Http/Requests/LoginRequest.php`, `app/Http/Requests/RegisterRequest.php`, `config/auth.php`, `bootstrap/app.php` |
| **Nuril Aqila Aswan** | `feature/api-testing` | API, pengujian, dokumentasi | `routes/web.php`, `postman/*`, `tests/*`, `docs/*`, `README.md` |

## Alur Branch (Git Flow Sederhana)

```
main (produksi / rilis)
 └── develop (integrasi semua fitur)
      ├── feature/database       ← Juanda
      ├── feature/master-data    ← Saskiyah
      ├── feature/proses-bisnis  ← Zalzabila
      ├── feature/keamanan       ← Rijal
      └── feature/api-testing    ← Nuril
```

## Langkah Kerja Harian

### 1. Clone repository (pertama kali)
```bash
git clone https://github.com/muhjuandaasrul/Reservasi-laboratorium.git sirelab
cd sirelab
```

### 2. Pindah ke branch masing-masing
```bash
# Contoh untuk Saskiyah:
git checkout feature/master-data

# Contoh untuk Juanda:
git checkout feature/database
```

### 3. Kerjakan tugas, lalu commit
```bash
git add .
git commit -m "[master-data] Tambah CRUD Schedule Controller"
# Atau: "[database] Buat migration tabel schedules"
# Atau: "[keamanan] Tambah middleware role admin"
# Atau: "[api-testing] Update Postman collection"
# Atau: "[proses-bisnis] Tambah logic approve reservasi"
```

### 4. Push ke GitHub
```bash
git push origin feature/master-data
```

### 5. Buat Pull Request di GitHub
- Dari branch `feature/xxx` → ke branch `develop`
- Minta minimal 1 review dari anggota lain
- Setelah di-approve, merge ke `develop`

### 6. Sinkronkan perubahan teman
```bash
# Ambil perubahan terbaru dari develop
git checkout feature/master-data
git pull origin develop
# Selesaikan konflik (jika ada), lalu lanjut kerja
```

## Aturan Commit Message

Format: `[area] Deskripsi singkat`

| Prefix | Pemilik |
|---|---|
| `[database]` | Juanda |
| `[master-data]` | Saskiyah |
| `[proses-bisnis]` | Zalzabila |
| `[keamanan]` | Rijal |
| `[api-testing]` | Nuril |
| `[docs]` | Siapa saja (dokumentasi umum) |
| `[fix]` | Siapa saja (perbaikan bug) |

## Urutan Kerja yang Disarankan

Karena ada dependensi antar tugas, ikuti urutan ini:

1. **Juanda** → Selesaikan migration, model, seeder, relasi terlebih dahulu
2. **Rijal** → Setup auth, middleware, request validation
3. **Saskiyah** → Buat controller master data (laboratories, schedules, equipment)
4. **Zalzabila** → Buat controller proses bisnis (reservations, usage_logs)
5. **Nuril** → Definisikan route API, buat Postman collection, tulis dokumentasi & pengujian

> ⚠️ **Catatan**: Karena kode UTS sudah ada, untuk UAS masing-masing anggota bisa **mengembangkan/memperbaiki** bagian mereka secara paralel.

## Mengatasi Konflik

Jika terjadi konflik saat merge:
1. Komunikasikan dengan anggota yang file-nya berkonflik
2. Selesaikan konflik bersama
3. Pastikan aplikasi tetap berjalan setelah merge (`php artisan migrate:fresh --seed && php artisan serve`)

## File yang TIDAK boleh di-commit
- `.env` (berisi kredensial lokal)
- `vendor/` (di-generate oleh Composer)
- `node_modules/` (di-generate oleh npm)
- `storage/logs/*`
