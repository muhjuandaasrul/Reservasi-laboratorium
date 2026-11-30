# TUGAS: Nuril Aqila Aswan — API, Pengujian, Dokumentasi
## Branch: feature/api-testing

### Tanggung Jawab
- Definisi route API
- Pengujian dengan Postman Collection
- Dokumentasi proyek (README, Logbook, ERD, Penggunaan AI)

### File yang Dikerjakan
- `routes/web.php` — Definisi semua route (web + API)
- `postman/SIRELAB.postman_collection.json` — Postman collection
- `tests/*` — Unit test & feature test
- `docs/LOGBOOK.md` — Logbook perkembangan proyek
- `docs/ERD.md` — Dokumentasi ERD (koordinasi dengan Juanda)
- `docs/PENGGUNAAN_AI.md` — Dokumentasi penggunaan AI
- `README.md` — Dokumentasi utama proyek

### Checklist UAS
- [ ] Update routes/web.php sesuai endpoint baru UAS
- [ ] Update Postman collection dengan request baru
- [ ] Jalankan Postman Collection Runner dan pastikan semua assertion pass
- [ ] Tulis unit test dengan PHPUnit
- [ ] Update README.md dengan fitur UAS
- [ ] Update LOGBOOK.md dengan progres UAS
- [ ] Update PENGGUNAAN_AI.md jika menggunakan AI
- [ ] Screenshot hasil pengujian

### Cara Kerja
```bash
git checkout feature/api-testing
# Kerjakan perubahan...
git add .
git commit -m "[api-testing] Deskripsi perubahan"
git push origin feature/api-testing
# Buat Pull Request ke develop di GitHub
```
