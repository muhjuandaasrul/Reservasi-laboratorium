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
- [ ] Migration tabel users (tambah kolom role & nim)
- [ ] Migration tabel laboratories
- [ ] Migration tabel equipment
- [ ] Migration tabel schedules
- [ ] Migration tabel reservations
- [ ] Migration tabel usage_logs
- [ ] Migration tabel pivot reservation_equipment
- [ ] Model User + relasi (hasMany reservations, usageLogs)
- [ ] Model Laboratory + relasi (hasMany schedules, equipment)
- [ ] Model Equipment + relasi (belongsTo laboratory, belongsToMany reservations)
- [ ] Model Schedule + relasi (belongsTo laboratory, hasMany reservations)
- [ ] Model Reservation + relasi (belongsTo user/schedule, belongsToMany equipment, hasOne usageLog)
- [ ] Model UsageLog + relasi (belongsTo reservation/user)
- [ ] Seeder: akun admin + 2 mahasiswa, 2 lab, 4 equipment, 3 jadwal, 1 reservasi
- [ ] Update docs/ERD.md dengan diagram relasi

### Cara Commit
```bash
git checkout feature/database
git add .
git commit -m "[database] Deskripsi perubahan"
git push origin feature/database
```
