# TUGAS: Zalzabila — Back-end Proses Bisnis
## Branch: feature/proses-bisnis

### Tanggung Jawab
- Controller untuk proses bisnis (reservations, usage_logs)
- Aturan bisnis: anti-bentrok, approve/reject, stok peralatan, pencatatan penggunaan

### File yang Dikerjakan
- `app/Http/Controllers/Api/ReservationController.php`
- `app/Http/Controllers/Api/UsageLogController.php`
- `app/Http/Requests/ReservationRequest.php`

### Checklist UAS
- [ ] Review dan perbaiki ReservationController (store, approve, reject, cancel)
- [ ] Review dan perbaiki UsageLogController (create, finish)
- [ ] Pastikan aturan bisnis anti-bentrok berjalan benar
- [ ] Pastikan validasi stok peralatan benar
- [ ] Tambah fitur baru sesuai UAS (misal: riwayat reservasi, laporan penggunaan)
- [ ] Pastikan response format konsisten

### Cara Kerja
```bash
git checkout feature/proses-bisnis
# Kerjakan perubahan...
git add .
git commit -m "[proses-bisnis] Deskripsi perubahan"
git push origin feature/proses-bisnis
# Buat Pull Request ke develop di GitHub
```
