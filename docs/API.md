# Kontrak API
Header: `Accept: application/json`, dan `Authorization: Bearer <token>` selain register/login.

| Metode & endpoint | Peran | Parameter | Sukses | Gagal |
|---|---|---|---|---|
| POST /api/register | publik | name, nim, email, password, password_confirmation | 201 | 422 |
| POST /api/login | publik | email, password | 200 | 401, 422, 429 |
| POST /api/logout, GET /api/me | login | - | 200 | 401 |
| GET /api/laboratories[/{id}], /api/schedules[/{id}], /api/equipment | login | schedules: laboratory_id | 200 | 401, 404 |
| POST, PUT /api/laboratories[/{id}] | admin | kode, nama, lokasi, kapasitas, deskripsi | 201/200 | 403, 422 |
| POST, PUT /api/schedules[/{id}] | admin | laboratory_id, tanggal, jam_mulai, jam_selesai | 201/200 | 403, 409, 422 |
| POST, PUT /api/equipment[/{id}] | admin | laboratory_id, nama, jumlah | 201/200 | 403, 422 |
| DELETE laboratories, schedules, equipment /{id} | admin | - | 204 | 403, 404, 409 |
| GET /api/reservations | login (mahasiswa: miliknya) | q, status | 200 | 401 |
| POST /api/reservations | login | schedule_id, keperluan, equipment[].id, equipment[].jumlah | 201 | 409, 422 |
| GET, DELETE /api/reservations/{id} | pemilik/admin | - | 200/204 | 403, 404, 409 |
| PATCH /api/reservations/{id}/approve, /reject | admin | reject: catatan_admin | 200 | 403, 409, 422 |
| GET, POST /api/usage-logs | login | reservation_id, catatan | 200/201 | 403, 409, 422 |
| PATCH /api/usage-logs/{id}/finish | pemilik/admin | - | 200 | 403, 409 |

## Contoh
`POST /api/reservations`
```json
{"schedule_id": 2, "keperluan": "Praktikum", "equipment": [{"id": 1, "jumlah": 1}]}
```
201 (diringkas):
```json
{"message": "Reservasi diajukan.", "data": {"id": 2, "status": "pending"}}
```
409:
```json
{"message": "Jadwal sudah dipesan dan disetujui untuk pengguna lain."}
```
