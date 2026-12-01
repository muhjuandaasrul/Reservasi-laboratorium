# TUGAS UTS: Muh. Juanda Asrul — Database
## Branch: feature/database

### Tanggung Jawab (UTS)
- ERD (Entity Relationship Diagram)
- Migration semua tabel
- Seeder data dummy
- Model & Relasi Eloquent

### File yang Dikerjakan
- `database/migrations/*` — Semua file migration
- `database/seeders/DatabaseSeeder.php` — Seeder data dummy
- `app/Models/*.php` — Model: User, Laboratory, Equipment, Schedule, Reservation, UsageLog
- `docs/ERD.md` — Dokumentasi ERD

### Checklist UTS
- [x] Migration tabel users (tambah kolom role & nim)
- [x] Migration tabel laboratories
- [x] Migration tabel equipment
- [x] Migration tabel schedules
- [x] Migration tabel reservations
- [x] Migration tabel usage_logs
- [x] Migration tabel pivot reservation_equipment
- [x] Model User + relasi (hasMany reservations, usageLogs)
- [x] Model Laboratory + relasi (hasMany schedules, equipment)
- [x] Model Equipment + relasi (belongsTo laboratory, belongsToMany reservations)
- [x] Model Schedule + relasi (belongsTo laboratory, hasMany reservations)
- [x] Model Reservation + relasi (belongsTo user/schedule, belongsToMany equipment, hasOne usageLog)
- [x] Model UsageLog + relasi (belongsTo reservation/user)
- [x] Seeder: akun admin + 2 mahasiswa, 2 lab, 4 equipment, 3 jadwal, 1 reservasi
- [x] Update docs/ERD.md dengan diagram relasi

### Cara Commit
```bash
git checkout feature/database
git add .
git commit -m "[database] Deskripsi perubahan"
git push origin feature/database
```
