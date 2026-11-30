# TUGAS: Muh. Juanda Asrul — Database
## Branch: feature/database

### Tanggung Jawab
- ERD (Entity Relationship Diagram)
- Migration (semua tabel)
- Seeder (data dummy)
- Model & Relasi Eloquent

### File yang Dikerjakan
- `database/migrations/*` — Semua file migration
- `database/seeders/DatabaseSeeder.php` — Seeder utama
- `database/factories/*` — Factory untuk testing
- `app/Models/*.php` — Semua model (User, Laboratory, Equipment, Schedule, Reservation, UsageLog)
- `docs/ERD.md` — Dokumentasi ERD

### Checklist UAS
- [ ] Review dan perbaiki migration UTS jika perlu
- [ ] Tambah migration baru jika ada tabel/kolom baru untuk UAS
- [ ] Perbaiki/tambah relasi di Model (hasMany, belongsTo, belongsToMany)
- [ ] Update seeder dengan data dummy yang lebih lengkap
- [ ] Buat factory untuk automated testing
- [ ] Update docs/ERD.md

### Cara Kerja
```bash
git checkout feature/database
# Kerjakan perubahan...
git add .
git commit -m "[database] Deskripsi perubahan"
git push origin feature/database
# Buat Pull Request ke develop di GitHub
```
