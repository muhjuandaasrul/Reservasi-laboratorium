# TUGAS UTS: Zalzabila — Back-end Proses Bisnis
## Branch: feature/proses-bisnis

### Tanggung Jawab (UTS)
- Controller reservasi & pencatatan penggunaan lab
- Aturan bisnis: anti-bentrok jadwal, approve/reject, stok peralatan

### File yang Dikerjakan
- `app/Http/Controllers/Api/ReservationController.php`
- `app/Http/Controllers/Api/UsageLogController.php`
- `app/Http/Requests/ReservationRequest.php`

### Checklist UTS
- [ ] ReservationController: index (admin lihat semua, mahasiswa lihat milik sendiri)
- [ ] ReservationController: store (ajukan reservasi + attach equipment via pivot)
- [ ] Aturan bisnis: cek anti-bentrok (slot sudah approved = 409)
- [ ] Aturan bisnis: cek duplikat reservasi aktif per user per slot
- [ ] Aturan bisnis: validasi equipment milik lab yang sama + cek stok
- [ ] ReservationController: show (detail + relasi user, schedule, equipment, usageLog)
- [ ] ReservationController: destroy (batal = ubah status ke cancelled, hanya saat pending)
- [ ] ReservationController: approve (admin, otomatis reject pending lain di slot sama)
- [ ] ReservationController: reject (admin, wajib isi catatan_admin)
- [ ] UsageLogController: index (list log penggunaan)
- [ ] UsageLogController: store (catat mulai pakai — hanya untuk reservasi approved)
- [ ] UsageLogController: finish (selesai pakai — ubah status jadi completed)
- [ ] ReservationRequest: validasi schedule_id, keperluan, equipment array

### Cara Commit
```bash
git checkout feature/proses-bisnis
git add .
git commit -m "[proses-bisnis] Deskripsi perubahan"
git push origin feature/proses-bisnis
```
