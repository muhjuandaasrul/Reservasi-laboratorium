# Panduan Kontribusi TIM SIRELAB

> **Tonggak UTS = Back-end selesai tuntas.**
> Semua API endpoint, database, keamanan, dan pengujian harus complete di tahap UTS.
> UAS nanti melanjutkan (front-end, integrasi, deploy, dll).

---

## Pembagian Tugas & Branch (UTS)

| Anggota | Branch | Tanggung Jawab UTS | File Utama |
|---|---|---|---|
| **Muh. Juanda Asrul** | `feature/database` | ERD, migration, seeder, model & relasi | `database/*`, `app/Models/*`, `docs/ERD.md` |
| **Saskiyah** | `feature/master-data` | CRUD master data (lab, jadwal, equipment) | `Controllers/Api/Laboratory,Schedule,EquipmentController` |
| **Zalzabila** | `feature/proses-bisnis` | Proses bisnis (reservasi, usage log, aturan bisnis) | `Controllers/Api/Reservation,UsageLogController` |
| **Rijal** | `feature/keamanan` | Auth, RBAC middleware, validasi, CSRF, hashing | `Controllers/Auth/*`, `Middleware/*`, `Requests/Login,Register` |
| **Nuril Aqila Aswan** | `feature/api-testing` | Route API, Postman 44 request, dokumentasi | `routes/*`, `postman/*`, `tests/*`, `docs/*`, `README` |

## Alur Branch

```
main ← rilis UTS (tag: uts-v1.0)
 └── develop ← integrasi semua fitur
      ├── feature/database       ← Juanda
      ├── feature/master-data    ← Saskiyah
      ├── feature/proses-bisnis  ← Zalzabila
      ├── feature/keamanan       ← Rijal
      └── feature/api-testing    ← Nuril
```

## Langkah Kerja

### 1. Clone (pertama kali saja)
```bash
git clone https://github.com/muhjuandaasrul/Reservasi-laboratorium.git sirelab
cd sirelab
```

### 2. Pindah ke branch masing-masing
```bash
git checkout feature/database       # Juanda
git checkout feature/master-data    # Saskiyah
git checkout feature/proses-bisnis  # Zalzabila
git checkout feature/keamanan       # Rijal
git checkout feature/api-testing    # Nuril
```

### 3. Kerjakan, commit, push
```bash
git add .
git commit -m "[area] Deskripsi singkat"
git push origin feature/nama-branch
```

### 4. Buat Pull Request di GitHub
- Dari `feature/xxx` → ke `develop`
- Minta minimal 1 anggota review
- Setelah approved, merge ke develop

### 5. Ambil update teman
```bash
git pull origin develop
```

## Format Commit Message

| Prefix | Pemilik | Contoh |
|---|---|---|
| `[database]` | Juanda | `[database] Buat migration tabel schedules` |
| `[master-data]` | Saskiyah | `[master-data] CRUD LaboratoryController` |
| `[proses-bisnis]` | Zalzabila | `[proses-bisnis] Logic approve reservasi` |
| `[keamanan]` | Rijal | `[keamanan] Tambah middleware EnsureRole` |
| `[api-testing]` | Nuril | `[api-testing] Update Postman collection` |
| `[fix]` | Siapa saja | `[fix] Perbaiki typo di migration` |

## Urutan Kerja (ada dependensi)

1. **Juanda** duluan → migration + model + seeder (fondasi)
2. **Rijal** → auth + middleware (proteksi endpoint)
3. **Saskiyah** → controller master data
4. **Zalzabila** → controller proses bisnis
5. **Nuril** → route, Postman, dokumentasi (pengujian akhir)

> Karena kode UTS sudah ada di `main`, semua bisa kerja **paralel** — cukup review dan perbaiki bagian masing-masing, lalu commit dari branch sendiri.

## Rilis UTS

Setelah semua PR di-merge ke `develop` dan dites:
```bash
git checkout main
git merge develop
git tag uts-v1.0
git push origin main --tags
```

## File yang TIDAK boleh di-commit
- `.env` (kredensial lokal)
- `vendor/` (Composer generate)
- `node_modules/` (npm generate)
