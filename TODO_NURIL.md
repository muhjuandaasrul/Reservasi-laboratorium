# TUGAS UTS: Nuril Aqila Aswan — API, Pengujian, Dokumentasi
## Branch: feature/api-testing
## Tonggak UTS: Back-end selesai tuntas

### Tanggung Jawab (UTS)
- Definisi route: web (session + CSRF) dan REST API (JSON + RBAC)
- Pengujian seluruh 22 endpoint dengan Postman Collection (44 request: sukses + gagal)
- Dokumentasi lengkap proyek

### File yang Dikerjakan
- `routes/web.php` — Semua route (web + API prefix)
- `postman/SIRELAB.postman_collection.json` — Postman collection 44 request + assertion
- `tests/*` — PHPUnit test
- `docs/LOGBOOK.md` — Catatan progres mingguan
- `docs/ERD.md` — Koordinasi dengan Juanda
- `docs/PENGGUNAAN_AI.md` — Dokumentasi penggunaan AI tools
- `README.md` — Dokumentasi utama proyek

### Checklist UTS
**Route (22 endpoint)**
- [ ] POST /api/register, /api/login (publik)
- [ ] POST /api/logout, GET /api/me (harus login)
- [ ] GET /api/laboratories, GET /api/laboratories/{id} (harus login)
- [ ] POST/PUT/DELETE /api/laboratories (admin only)
- [ ] GET /api/schedules, GET /api/schedules/{id} (harus login)
- [ ] POST/PUT/DELETE /api/schedules (admin only)
- [ ] GET /api/equipment (harus login)
- [ ] GET/POST /api/reservations (login, mahasiswa: milik sendiri)
- [ ] GET/DELETE /api/reservations/{id} (pemilik / admin)
- [ ] PATCH /api/reservations/{id}/approve, /reject (admin)
- [ ] GET/POST /api/usage-logs (login)
- [ ] PATCH /api/usage-logs/{id}/finish (pemilik / admin)
- [ ] Web routes: /, /login, /register, /dashboard, /logout

**Pengujian Postman**
- [ ] 44 request lengkap (sukses + skenario gagal)
- [ ] Assertion status code: 200/201/204 sukses, 401/403/404/409/422 gagal
- [ ] Collection Runner berjalan berurutan setelah migrate:fresh --seed
- [ ] Variable base_url = http://127.0.0.1:8000

**Dokumentasi**
- [ ] README.md: cara setup, akun uji, fitur, endpoint, pembagian tugas
- [ ] docs/LOGBOOK.md: catatan progres per minggu
- [ ] docs/PENGGUNAAN_AI.md: dokumentasi tools AI yang dipakai
- [ ] docs/ERD.md: sinkron dengan migration Juanda

### Cara Commit
```bash
git checkout feature/api-testing
git add .
git commit -m "[api-testing] Deskripsi perubahan"
git push origin feature/api-testing
```
