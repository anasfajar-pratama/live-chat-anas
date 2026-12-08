# Design — Live Chat Realtime Backend

Dokumen ini menjelaskan arsitektur dan keputusan desain sistem. Untuk dokumentasi lengkap
(instalasi, API reference, skema DB, testing) lihat `documentation.html`.

---

## 1. Arsitektur Tingkat Tinggi

```
┌────────────┐   HTTP (REST)    ┌──────────────────────┐
│  Client A  │ ────────────────▶│                      │
│ (browser)  │                  │   Laravel App        │
│            │◀──── WebSocket ──│   (API + Events)     │
└────────────┘                  │                      │
                                │  MessageController    │
┌────────────┐   HTTP (REST)    │        │              │
│  Client B  │ ────────────────▶│        ▼              │
│ (browser)  │                  │  MessageSaved         │
│            │                  │  broadcast(MessageSent)│
│            │◀──── WebSocket ──│        │              │
└────────────┘                  └────────┼──────────────┘
                                         │ publish
                                         ▼
                              ┌────────────────────┐
                              │  Laravel Reverb    │  :8080
                              │  (WebSocket server)│
                              └─────────┬──────────┘
                                        │ fan-out
                        ┌───────────────┴───────────────┐
                        ▼                               ▼
                  Client A channel               Client B channel
                    chat.{roomId}                  chat.{roomId}
```

### Alur Kirim Pesan
1. Client `POST /api/messages` dengan `room_id`, `user_id`, `body`.
2. `MessageController` memvalidasi lalu menyimpan `Message` ke database.
3. Controller memanggil `broadcast(new MessageSent($message))`.
4. Karena `MessageSent implements ShouldBroadcast`, Laravel mengirim event ke Reverb
   melalui broadcasting driver `reverb`.
5. Reverb mem-fan-out event ke **semua** koneksi yang subscribe ke channel publik
   `chat.{roomId}`.
6. Setiap client menerima event `MessageSent` berisi payload pesan lengkap.

---

## 2. Kenapa Public Channel (`chat.{roomId}`)?

Requirement menyebut subscription realtime per room lewat `ws/chat/{roomId}`. Karena demo
harus membuktikan **banyak client menerima pesan yang sama** tanpa kompleksitas auth
(create user belum tentu menghasilkan sesi login), channel dibuat **public**. Ini pilihan
sadar untuk kesederhanaan demo; lihat bagian *Future Improvements* untuk opsi private channel.

Channel name: `chat.{roomId}` — sesuai pemetaan `ws/chat/{roomId}`.

---

## 3. Komponen Backend

| Layer | File | Tanggung jawab |
| --- | --- | --- |
| Route | `routes/api.php`, `routes/web.php` | Definisi endpoint REST + halaman demo |
| Controller | `app/Http/Controllers/Api/*` | Validasi, orkestrasi, response JSON |
| Model | `app/Models/{User,Room,Message}.php` | Relasi Eloquent |
| Event | `app/Events/MessageSent.php` | `ShouldBroadcast`, payload + channel |
| Migration | `database/migrations/*` | Skema `rooms`, `messages` |
| Seeder | `database/seeders/DatabaseSeeder.php` | Data demo |
| Broadcast config | `config/broadcasting.php`, `config/reverb.php` | Driver & server |
| Demo client | `resources/views/chat.blade.php` | HTML/JS multi-client proof |

---

## 4. Skema Database

### `users`
| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint PK | |
| name | varchar(100) | |
| email | varchar unique | |
| password | varchar | hashed |
| timestamps | | |

### `rooms`
| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint PK | |
| name | varchar(100) | |
| description | text nullable | |
| created_by | bigint FK → users.id | cascade delete |
| timestamps | | |

### `messages`
| Kolom | Tipe | Catatan |
| --- | --- | --- |
| id | bigint PK | |
| room_id | bigint FK → rooms.id | cascade delete, index `(room_id, created_at)` |
| user_id | bigint FK → users.id | cascade delete |
| body | text | |
| timestamps | | |

Relasi: `User 1—N Room (created_by)`, `User 1—N Message`, `Room 1—N Message`.

---

## 5. Kontrak Event Broadcast

**Event name:** `MessageSent`
**Channel:** `chat.{roomId}` (public)

Payload:
```json
{
  "message": {
    "id": 1,
    "room_id": 1,
    "user_id": 1,
    "body": "Hello",
    "created_at": "2026-12-08T05:00:00+00:00",
    "user": { "id": 1, "name": "Anas" }
  }
}
```

---

## 6. Keputusan Desain Lain

- **SQLite default** — tanpa setup server DB, cocok untuk demo; mudah diganti MySQL/PostgreSQL
  via `.env`.
- **`QUEUE_CONNECTION=sync`** — broadcast dikirim segera (cukup untuk demo). Untuk produksi,
  ganti ke queue driver agar request API tidak menunggu pengiriman ke Reverb (lihat bonus queue).
- **Payload diformat eksplisit** di `MessageController::format()` dan `MessageSent::broadcastWith()`
  agar kontrak yang diterima client konsisten antara response REST dan event WebSocket.
- **Broadcast tanpa `toOthers()`** — pengirim juga menerima event, memastikan semua subscriber
  (termasuk pengirim dari tab lain) sinkron.
- **Alias endpoint singular & plural** (`/api/user` vs `/api/users`, `/api/message` vs `/api/messages`)
  untuk memenuhi saran di `batasan.md` tanpa mengorbankan konvensi REST.

---

## 7. Validasi & Error Handling

- Validasi via `$request->validate()`; error otomatis jadi JSON `422` untuk prefix `api/*`
  (dikonfigurasi di `bootstrap/app.php`).
- Foreign key memakai aturan `exists:` sehingga `room_id`/`user_id`/`created_by` yang tidak valid
  ditolak.
- `email` unik pada user creation.
- Respons sukses seragam dalam bentuk `{ "data": ... }`.

---

## 8. Testing

- Feature test untuk users, rooms, messages (`tests/Feature/*`).
- `MessageApiTest` memakai `Event::fake()` untuk memastikan `MessageSent` di-dispatch ke channel
  yang benar.
- Pengujian realtime end-to-end dengan dua WebSocket client (lihat dokumentasi HTML).

---

## 9. Future Improvements (Bonus)

- JWT/Sanctum auth + **private channel** dengan authorization per room.
- Queue worker untuk broadcast (`QUEUE_CONNECTION=database` + `queue:work`).
- Typing indicators & presence (online status).
- Docker Compose (app + reverb + queue + db).
- CI/CD pipeline (GitHub Actions: lint, test).
- Rate limiting endpoint pesan.
- Pagination kursor untuk histori pesan.
