# ERD SIRELAB

```mermaid
erDiagram
    users ||--o{ reservations : "mengajukan (1:N)"
    laboratories ||--o{ schedules : "memiliki (1:N)"
    laboratories ||--o{ equipment : "memiliki (1:N)"
    schedules ||--o{ reservations : "dipesan (1:N)"
    reservations ||--o| usage_logs : "dicatat (1:1)"
    reservations }o--o{ equipment : "meminjam (N:M)"

    users { bigint id PK
            string name
            string email UK
            string password
            enum role "admin|mahasiswa"
            string nim UK }
    laboratories { bigint id PK
            string kode UK
            string nama
            string lokasi
            smallint kapasitas
            text deskripsi }
    equipment { bigint id PK
            bigint laboratory_id FK
            string nama
            int jumlah
            enum kondisi }
    schedules { bigint id PK
            bigint laboratory_id FK
            date tanggal
            time jam_mulai
            time jam_selesai }
    reservations { bigint id PK
            bigint user_id FK
            bigint schedule_id FK
            string keperluan
            enum status "pending|approved|rejected|cancelled|completed"
            text catatan_admin }
    usage_logs { bigint id PK
            bigint reservation_id FK,UK
            datetime waktu_mulai
            datetime waktu_selesai
            text catatan }
    reservation_equipment { bigint id PK
            bigint reservation_id FK
            bigint equipment_id FK
            int jumlah }
```

Tabel bisnis: laboratories, equipment, schedules, reservations, usage_logs (+ users dan pivot reservation_equipment).
Relasi: one-to-many (laboratories→schedules, users→reservations, dst.), one-to-one (reservations↔usage_logs), many-to-many (reservations↔equipment lewat pivot).
