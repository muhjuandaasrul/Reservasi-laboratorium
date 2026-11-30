# TUGAS: Rijal — Keamanan dan Validasi
## Branch: feature/keamanan

### Tanggung Jawab
- Autentikasi (login, register, logout)
- RBAC (Role-Based Access Control) — middleware role
- Form Request validation untuk auth
- Keamanan: CSRF, hashing, throttle

### File yang Dikerjakan
- `app/Http/Controllers/Auth/AuthController.php`
- `app/Http/Middleware/EnsureRole.php`
- `app/Http/Middleware/ForceJson.php`
- `app/Http/Requests/LoginRequest.php`
- `app/Http/Requests/RegisterRequest.php`
- `config/auth.php`
- `bootstrap/app.php` (registrasi middleware)

### Checklist UAS
- [ ] Implementasi Sanctum API Token untuk autentikasi API (gantikan session auth di API)
- [ ] Review dan perbaiki middleware EnsureRole
- [ ] Tambah rate limiting / throttle yang lebih ketat
- [ ] Pastikan semua endpoint terproteksi dengan benar
- [ ] Tambah fitur ganti password / profil jika diperlukan
- [ ] Pastikan CSRF dan XSS protection berjalan

### Cara Kerja
```bash
git checkout feature/keamanan
# Kerjakan perubahan...
git add .
git commit -m "[keamanan] Deskripsi perubahan"
git push origin feature/keamanan
# Buat Pull Request ke develop di GitHub
```
