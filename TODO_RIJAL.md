# TUGAS UTS: Rijal — Keamanan dan Validasi
## Branch: feature/keamanan
## Tonggak UTS: Back-end selesai tuntas

### Tanggung Jawab (UTS)
- Autentikasi lengkap (register, login, logout, me)
- RBAC 2 role (admin & mahasiswa) via middleware
- Form Request validation untuk auth
- Proteksi: CSRF form web, password hashing, throttle login

### File yang Dikerjakan
- `app/Http/Controllers/Auth/AuthController.php`
- `app/Http/Middleware/EnsureRole.php`
- `app/Http/Middleware/ForceJson.php`
- `app/Http/Requests/LoginRequest.php`
- `app/Http/Requests/RegisterRequest.php`
- `bootstrap/app.php` (registrasi middleware)

### Checklist UTS
- [x] AuthController: register (role otomatis mahasiswa, password di-hash via cast)
- [x] AuthController: login (session auth, support JSON + web redirect)
- [x] AuthController: logout (invalidate session, regenerate token)
- [x] AuthController: me (return data user yang sedang login)
- [x] Middleware EnsureRole: cek role user, return 403 jika tidak sesuai
- [x] Middleware ForceJson: paksa Accept: application/json untuk /api/*
- [x] LoginRequest: validasi email (required, email) + password (required)
- [x] RegisterRequest: validasi name, email (unique), nim, password (min 8, confirmed)
- [x] Throttle login: maksimal 10 percobaan per menit
- [x] CSRF aktif untuk form web (login, register, logout)
- [x] Endpoint /api/* dikecualikan dari CSRF (untuk Postman)
- [x] Registrasi middleware di bootstrap/app.php (alias role + json)

### Cara Commit
```bash
git checkout feature/keamanan
git add .
git commit -m "[keamanan] Deskripsi perubahan"
git push origin feature/keamanan
```
