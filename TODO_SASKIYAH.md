# TUGAS UTS: Saskiyah — Back-end Master Data
## Branch: feature/master-data

### Tanggung Jawab (UTS)
- Controller CRUD untuk data master (laboratories, schedules, equipment)
- Form Request validation untuk master data

### File yang Dikerjakan
- `app/Http/Controllers/Api/LaboratoryController.php`
- `app/Http/Controllers/Api/ScheduleController.php`
- `app/Http/Controllers/Api/EquipmentController.php`
- `app/Http/Requests/LaboratoryRequest.php`
- `app/Http/Requests/ScheduleRequest.php`

### Checklist UTS
- [x] LaboratoryController: index (list semua lab)
- [x] LaboratoryController: store (tambah lab — admin only)
- [x] LaboratoryController: show (detail lab + equipment + schedules)
- [x] LaboratoryController: update (edit lab — admin only)
- [x] LaboratoryController: destroy (hapus lab — cek relasi jadwal, 409 jika masih ada)
- [x] LaboratoryRequest: validasi kode (unique, max 20), nama, lokasi, kapasitas, deskripsi
- [x] ScheduleController: index, show (semua user login)
- [x] ScheduleController: store, update, destroy (admin only)
- [x] ScheduleRequest: validasi laboratory_id, tanggal, jam_mulai, jam_selesai
- [x] EquipmentController: index (list equipment)
- [x] Response format JSON konsisten: `{ "data": ... }` atau `{ "message": ..., "data": ... }`

### Cara Commit
```bash
git checkout feature/master-data
git add .
git commit -m "[master-data] Deskripsi perubahan"
git push origin feature/master-data
```
