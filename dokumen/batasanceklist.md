# Checklist Pemenuhan `batasan.md`

Status per item requirement. Legenda: `[x]` selesai & terverifikasi, `[ ]` belum, `[~]` sebagian/opsional.

Sumber requirement: [`batasan.md`](./batasan.md)

---

## Allowed Broadcast Technology
- [x] **Laravel Reverb** — dipakai sebagai WebSocket server (`laravel/reverb` v1.14).
- [x] Laravel WebSocket / Soketi / Pusher / Redis Pub/Sub / Ratchet / Socket.IO bridge — *tidak dipakai* (dipilih Reverb; semuanya termasuk opsi yang diizinkan, cukup salah satu).

## Mandatory Stack
- [x] **PHP 8.2+** — berjalan di PHP 8.3.37.
- [x] **Laravel 11 atau versi stabil terbaru** — Laravel 13.45.0 (stabil terbaru).
- [x] **MySQL/PostgreSQL/SQLite** — default **SQLite** (`database/database.sqlite`); config MySQL/PG tetap tersedia di `config/database.php`.
- [x] **REST API Architecture** — seluruh endpoint di `routes/api.php` dengan controller `app/Http/Controllers/Api/*`.
- [x] **Git version control** — repo git `branch: main`, remote `origin` → [github.com/anasfajar-pratama/live-chat-anas](https://github.com/anasfajar-pratama/live-chat-anas.git).

## Minimum Features
- [x] **Create user API** — `POST /api/users` (dan alias `POST /api/user`).
- [x] **Create room API** — `POST /api/rooms`.
- [x] **Send message API** — `POST /api/messages` (dan alias `POST /api/message`).
- [x] **Retrieve room messages API** — `GET /api/rooms/{room}/messages`.
- [x] **Realtime broadcasting** — event `App\Events\MessageSent` (`ShouldBroadcast`) via Reverb.
- [x] **Multiple clients receive broadcasted event** — terverifikasi ulang pada UI terbaru: 2 sesi browser terpisah (Anas & Alice) menerima event `MessageSent` yang sama; screenshot diperbarui di §9.3.

## Suggested API Endpoints
- [x] `api/user` — create + list user (`GET`/`POST`).
- [x] `api/rooms` — create + list room (`GET`/`POST`), plus `GET /api/rooms/{id}`.
- [x] `api/message` — send message (`POST`).
- [x] `api/rooms/{id}/messages` — get room messages (`GET`).
- [x] `ws/chat/{roomId}` — realtime room subscription, dipetakan ke **channel publik `chat.{roomId}`** di Reverb (subscribe lewat protokol Pusher v7).

## Realtime / WebSocket Testing
- [x] **Demonstrate realtime broadcasting** — dibuktikan dengan 2 sesi browser terpisah yang berbagi satu broadcast pada room yang sama.
- [x] **Multiple clients connect simultaneously** — 2 sesi browser aktif bersamaan, keduanya berstatus `subscribed to room 1`.
- [x] **Message from one client received instantly by others** — pesan dari Anas langsung muncul di panel Alice (badge `LIVE`, border hijau) tanpa reload.
- [x] **Screenshot / recording dalam dokumentasi PDF** — 3 screenshot nyata dari UI terbaru ada di `dokumen/screenshots/` dan disisipkan di `documentation.html` §9.3.

## Accepted WebSocket Testing Methods
- [x] **Simple HTML/JavaScript frontend** — halaman demo di `/` (`resources/views/chat.blade.php`).
- [x] **Laravel Echo client** — protokol kompatibel Echo/Pusher JS (demo memakai Pusher JS terhadap Reverb).
- [x] **wscat / Postman / Insomnia / Vue / React** — didukung; Postman collection disertakan (`dokumen/live-chat.postman_collection.json` berisi request WebSocket `WebSocket (Reverb) - subscribe chat.{roomId}`).

## Recommended Architecture
- [x] **Laravel Events + Broadcasting** dipakai dengan benar (`ShouldBroadcast`, `broadcastOn`, `broadcastWith`) — bukan raw WebSocket manual.
- [x] Laravel Reverb — dipakai.
- [~] **Queues** — event broadcast berjalan (`QUEUE_CONNECTION=sync`). Broadcast via queue worker belum diaktifkan secara khusus (poin plus, bukan wajib).

## Deliverables
- [x] **Github/Gitlab/Bitbucket repository** — [github.com/anasfajar-pratama/live-chat-anas](https://github.com/anasfajar-pratama/live-chat-anas.git); remote `origin` aktif, branch `main`, 4 commit.
- [~] **Documentation PDF** — dokumen **HTML** sudah lengkap dan final di `dokumen/documentation.html` (termasuk screenshot UI terbaru); konversi ke PDF belum.
- [x] **Postman / Insomnia collection** — `dokumen/live-chat.postman_collection.json`.
- [~] **Database export if necessary** — tidak wajib (SQLite); skema + seeder tersedia, cukup `php artisan migrate --seed`. File `.sqlite` tidak di-commit.
- [ ] **Deployment / demo URL (optional)** — belum (opsional).

## Documentation PDF Requirements
- [x] Project overview & architecture explanation — `intro.md`, `design.md`, `documentation.html`.
- [x] Installation & setup guide — di `documentation.html`.
- [x] Environment configuration — `.env.example` + tabel env di `documentation.html`.
- [x] Database migration instruction — `php artisan migrate --seed`.
- [x] Broadcasting / WebSocket setup — section Reverb di `documentation.html`.
- [x] API documentation with request & response examples — `documentation.html`.
- [x] Database schema explanation — `design.md` + `documentation.html`.
- [x] Realtime testing screenshots — sudah ada (UI terbaru, UI direfresh ulang) dan disisipkan di `documentation.html` §9.3.
- [x] Assumptions and future improvements — `design.md` §9 + `documentation.html`.

## Evaluation Criteria (self-assessment)
- [x] Code structure & architecture (25%) — controller/model/event terpisah, event broadcast tersendiri.
- [x] API design quality (20%) — RESTful + konsisten `{ "data": ... }`, validasi, status code tepat.
- [x] Realtime implementation (25%) — Reverb + `ShouldBroadcast` (laravel/reverb v1.14.0), terverifikasi multi-client.
- [x] Validation & error handling (10%) — `$request->validate()`, 422 JSON, FK `exists:`, email unik.
- [x] Documentation quality (15%) — intro, design, dokumentasi HTML final, Postman.
- [~] Git usage & organization (5%) — repo + remote aktif, 4 commit (`v1 livechat` → `Bump shivammathur/setup-php` → `tampilan` → merge).

## Bonus Points
- [ ] Docker setup — belum.
- [ ] JWT/Sanctum authentication — belum (channel publik).
- [~] Queue implementation — broadcast tersedia lewat jalur event; konfigurasi driver queue untuk broadcast belum diaktifkan penuh.
- [x] **Unit / feature testing** — 11 test, 36 assertions, semua PASS (`tests/Feature/*`, `tests/Unit/*`) — diverifikasi ulang.
- [~] **CI/CD pipeline** — workflow `.github/workflows/tests.yml` ada (matrix PHP 8.3/8.4/8.5, `pdo_sqlite`, trigger push/PR) dengan action yang sudah di-pin; status run di remote belum diverifikasi.
- [ ] Cloud/VPS deployment — belum.
- [x] **Frontend demo page** — `resources/views/chat.blade.php` di `/` (UI sudah dirapikan: layout proporsional, bubble zigzag, badge `LIVE`, indikator status).
- [ ] Typing indicators — belum.
- [ ] Presence / online status — belum.

---

## Catatan / Tindakan Lanjutan
1. **Commit history** — repo sudah punya remote `origin` dan 4 commit. Pecah pekerjaan jadi beberapa commit logis agar poin "Git Usage" maksimal.
2. **Screenshot realtime** — ✅ sudah diperbarui ke UI terbaru di `dokumen/screenshots/` dan disisipkan di `documentation.html` §9.3.
3. **PDF final** — konversi `dokumen/documentation.html` → PDF (Print to PDF).
4. (Opsional) aktifkan queue broadcast, Sanctum/private channel, Docker.
