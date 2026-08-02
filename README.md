# Srawuna

Srawuna adalah sistem manajemen event dan ticketing berbasis Laravel.
Alur utamanya mencakup pembuatan event, reservation kuota, pembayaran via Midtrans,
penerbitan tiket QR, check-in realtime, dashboard penjualan, dan export laporan.

> Status saat ini: aplikasi aktif dalam pengembangan. Core features sudah berjalan.
> Versi: 1.3.1.

## Fitur Utama

- Multi-role admin, organizer, dan peserta.
- Organisasi dan event staff kontekstual.
- Ticket type, kuota, dan reservation; promo menjadi fitur Should setelah core MVP.
- Payment adapter dengan dummy demo dan provider sandbox.
- Receipt-first webhook, free order, dan late-payment full refund.
- QR ticket dengan secret yang disimpan sebagai hash.
- Check-in realtime dengan perlindungan duplicate.
- Komisi default dan override per organizer.
- Dashboard finansial dan export asynchronous.
- Audit untuk aksi berisiko tinggi.

## Demo Flow

```mermaid
flowchart LR
    A["Organizer publish event"] --> B["Peserta checkout"]
    B --> C["Payment confirmed"]
    C --> D["QR ticket issued"]
    D --> E["Petugas scan"]
    E --> F["Counter check-in realtime"]
```

Fokus demo pertama adalah alur checkout sampai QR dan satu layar monitor check-in
yang berubah langsung setelah scan. Screenshot dan GIF akan ditambahkan setelah
implementasi UI tersedia; dokumen ini tidak menampilkan mock seolah aplikasi sudah
berjalan.

## Stack Aktual

- **Backend:** Laravel 13, PHP 8.3+
- **Frontend:** Inertia.js, Vue 3, TypeScript, Vite
- **UI:** Tailwind CSS
- **Database:** PostgreSQL (runtime lokal aktif)
- **Queue, Cache, Session:** database driver (runtime lokal aktif); Redis tersedia sebagai target production
- **Realtime:** log driver (runtime lokal aktif); Laravel Reverb tersedia sebagai target production
- **File Storage:** local saat development; S3-compatible private storage menjadi target production
- **Payment:** Midtrans Snap Sandbox + `MockGatewayAdapter`; fokus awal QRIS
- **Email:** log driver saat development; transactional provider diperlukan untuk production
- **Export:** Laravel Excel + Dompdf

## Dokumentasi

- [Product Requirements](./docs/Prd.md)
- [Architecture](./docs/Architecture.md)
- [Product Design](./docs/Design.md)
- [Business Rules](./docs/Rules.md)
- [Database Schema](./docs/Schema.md)
- [Pengujian dan Status API](./docs/Testing.md)
- [Branch and Pull Request Strategy](./docs/Branching.md)

Nama file di atas adalah nama kanonis dan sengaja tidak memakai akhiran `(1)`.
Simpan hanya satu salinan dengan nama tersebut agar link internal selalu membuka
blueprint terbaru.

## Keputusan Penting

- Modular monolith dipilih untuk menjaga transaction inventori dan payment tetap
  sederhana.
- Venue disimpan sebagai snapshot event sampai ada kebutuhan reuse.
- Payout berada di luar MVP; sistem hanya menghitung organizer net.
- Realtime diprioritaskan untuk check-in.
- Dummy payment adapter membuat reviewer dapat mencoba flow tanpa akun sandbox.
- MVP hanya mendukung full refund, bukan partial refund per tiket.
- Semua public ID memakai UUID.
- Akses hybrid hanya melalui Ticket Wallet privat.
- Check-in attempt dipurge 90 hari setelah event berakhir.

## Git Workflow

`main` hanya memuat perubahan yang sudah siap. Setiap fitur, perbaikan, dokumentasi,
atau pekerjaan teknis dibuat pada branch terpisah dan masuk melalui pull request.
Peta branch, dependency, serta aturan merge tersedia di
[Branching.md](./docs/Branching.md).

## Menjalankan Lokal

### Prasyarat
- PHP 8.3+
- PostgreSQL 16+
- Redis
- Node.js 18+ dan npm
- Composer

### Setup

```bash
# 1. Install dependencies
composer install
npm install

# 2. Buat file .env dari contoh
cp .env.example .env

# 3. Generate app key
php artisan key:generate

# 4. Atur koneksi database dan Midtrans di .env
# DB_HOST, DB_DATABASE, DB_USERNAME, DB_PASSWORD
# PAYMENT_GATEWAY, MIDTRANS_SERVER_KEY, MIDTRANS_CLIENT_KEY
# MIDTRANS_IS_PRODUCTION=false untuk Sandbox

# 5. Jalankan migrasi dan seeder
php artisan migrate --seed

# 6. Build frontend assets
npm run build

# 7. Jalankan server lokal
php artisan serve
```

### Development dengan Mock Payment
Untuk menguji alur pembayaran tanpa koneksi ke Midtrans, set di `.env`:
```env
PAYMENT_GATEWAY=mock
```
Ini mengaktifkan `MockGatewayAdapter` dan mencegah request eksternal ke Midtrans.
Untuk Sandbox, gunakan `PAYMENT_GATEWAY=midtrans` bersama server/client key Sandbox.
Test suite selalu memaksa adapter `mock`, sehingga automated test tidak memakai network
atau membuat transaksi/refund pada akun Midtrans.

### Menguji Webhook Midtrans
Gunakan tunneling seperti Cloudflare Tunnel untuk mengekspos localhost:
```bash
cloudflared tunnel --url http://127.0.0.1:8000
```
Masukkan URL yang dihasilkan ke Midtrans Sandbox → Settings → Payment → Notification URL
(format: `https://<tunnel-url>/api/webhooks/payment`).

## Status Validasi

Snapshot lokal pada 2 Agustus 2026:

- 112 route terdaftar: 33 API route dan 32 route dilindungi Laravel Sanctum.
- Webhook payment publik dilindungi rate limiter `webhook`.
- 28 migration berhasil dijalankan pada database development.
- `php artisan test`: **93 test lulus, 273 assertion**.
- Test menggunakan SQLite in-memory dan `MockGatewayAdapter`; hasil ini bukan bukti
  keberhasilan koneksi live ke Midtrans Sandbox.

Detail coverage, isolasi Midtrans, dan cara memperbarui metrik tersedia di
[docs/Testing.md](./docs/Testing.md).

## Roadmap Build

- [x] Auth, role, organisasi, dan komisi.
- [x] Event, ticket type, dan inventori.
- [x] Checkout, reservation, dan payment adapter (Midtrans Snap + Mock).
- [x] Ticket issuance, QR, dan email.
- [x] Scanner serta check-in realtime.
- [x] Dashboard penjualan, refund flow, dan organizer settings.
- [ ] Export laporan (PDF/Excel) — in progress.
- [ ] Production hardening, rate limiting, dan audit log lengkap.
