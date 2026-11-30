# TUGAS: Saskiyah — Back-end Master Data
## Branch: feature/master-data

### Tanggung Jawab
- Controller CRUD untuk data master (laboratories, schedules, equipment)
- Form Request validation untuk master data

### File yang Dikerjakan
- `app/Http/Controllers/Api/LaboratoryController.php`
- `app/Http/Controllers/Api/ScheduleController.php`
- `app/Http/Controllers/Api/EquipmentController.php`
- `app/Http/Requests/LaboratoryRequest.php`
- `app/Http/Requests/ScheduleRequest.php`

### Checklist UAS
- [ ] Review dan perbaiki LaboratoryController (CRUD lengkap)
- [ ] Review dan perbaiki ScheduleController (CRUD lengkap)
- [ ] Review dan perbaiki EquipmentController (tambah CRUD lengkap jika belum)
- [ ] Pastikan response format konsisten (JSON API)
- [ ] Tambah fitur baru sesuai kebutuhan UAS (misal: pagination, filter, search)
- [ ] Tambah EquipmentRequest jika belum ada

### Cara Kerja
```bash
git checkout feature/master-data
# Kerjakan perubahan...
git add .
git commit -m "[master-data] Deskripsi perubahan"
git push origin feature/master-data
# Buat Pull Request ke develop di GitHub
```
