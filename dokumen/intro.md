# Live Chat — Realtime Backend (Laravel)

## Ringkasan

Project ini adalah **backend live chat realtime** berbasis **Laravel 13** dengan **REST API** dan
**WebSocket broadcasting** menggunakan **Laravel Reverb**. User dapat membuat chat room, mengirim
pesan, dan **semua client yang subscribe ke room tersebut langsung menerima pesan secara realtime**
tanpa polling.

Fokus: implementasi broadcasting yang benar memakai **Laravel Events + Broadcasting (ShouldBroadcast)**
di atas Reverb, bukan menangani raw WebSocket secara manual.

## Fitur

- Create user API, list user API
- Create room API, list room API, detail room API
- Send message API (persist ke database + broadcast event)
- Retrieve room messages API (histori, urut berdasarkan waktu)
- Realtime broadcasting ke **semua subscriber** room (`chat.{roomId}`)
- Demo client HTML/JS (`/`) untuk membuktikan multi-client realtime
- Feature testing (PHPUnit)
- Seeder data demo

## Stack

| Komponen | Teknologi |
| --- | --- |
| Framework | Laravel 13.x (PHP 8.3) |
| Database | SQLite (default), mendukung MySQL/PostgreSQL |
| Broadcast | Laravel Reverb 1.x (WebSocket server) |
| Protokol client | Pusher protocol v7 (kompatibel Laravel Echo / Pusher JS) |
| Testing | PHPUnit 12 |

## Cara Menjalankan Singkat

```bash
composer install
cp .env.example .env
php artisan key:generate
touch database/database.sqlite
php artisan migrate --seed

# Terminal 1: WebSocket server
php artisan reverb:start

# Terminal 2: HTTP server
php artisan serve
```

Buka `http://127.0.0.1:8000` di dua tab browser, pilih user & room yang sama, klik **Subscribe**,
lalu kirim pesan. Kedua tab menerima pesan secara instan.

## Endpoint Utama

| Method | Endpoint | Fungsi |
| --- | --- | --- |
| GET | `/api/config` | Kredensial Reverb untuk client |
| GET | `/api/users` | List user |
| POST | `/api/users` | Create user |
| GET | `/api/rooms` | List room |
| POST | `/api/rooms` | Create room |
| GET | `/api/rooms/{id}` | Detail room |
| POST | `/api/messages` | Kirim pesan (broadcast) |
| GET | `/api/rooms/{id}/messages` | Histori pesan room |
| WS | `chat.{roomId}` | Subscribe realtime via Reverb |

> Dokumentasi lengkap: `dokumen/documentation.html` (siap cetak ke PDF),
> `dokumen/design.md` (arsitektur), `dokumen/batasan.md` (requirement).
>
> Repository: <https://github.com/anasfajar-pratama/live-chat-anas.git>
