# Pengujian dan Status API

## Metadata

- Diperbarui: 2 Agustus 2026
- Lingkungan test: PHPUnit 12, SQLite in-memory
- Payment gateway saat test: `MockGatewayAdapter`

Dokumen ini mencatat snapshot hasil pengujian yang benar-benar dijalankan. Angka di
bawah bukan target permanen; perbarui setelah route, migration, atau test berubah.

## Snapshot Terverifikasi

| Metrik | Hasil |
|---|---:|
| Total route | 112 |
| API route | 33 |
| Route dengan Laravel Sanctum | 32 |
| Payment webhook dengan rate limiter `webhook` | 1 |
| Migration pada database development | 28 |
| Automated test | 93 lulus |
| Assertion | 273 lulus |

Validasi terakhir:

```bash
php artisan test
```

Hasil final pada sesi ini adalah `93 passed (273 assertions)` tanpa kegagalan.

## Cakupan API yang Diuji

Feature test saat ini mencakup area berikut:

- autentikasi, registrasi, verifikasi email, profil, dan assignment role awal;
- organisasi, capability member, verifikasi organizer, dan komisi;
- event lifecycle, ticket type, inventori, checkout, reservation, dan order;
- inisiasi payment, free order, webhook settlement, dan finalisasi inventori;
- refund organizer, review atau direct refund admin, serta late-payment refund;
- penerbitan tiket, wallet privat, QR, PDF, dan akses event hybrid;
- check-in valid, duplicate, invalid secret, wrong event, void, dan check-in window;
- dashboard penjualan, export laporan, audit log, retention, dan repair command.

Daftar ini merangkum suite yang ada, bukan jaminan seluruh kombinasi edge case telah
diuji. Concurrency lintas koneksi PostgreSQL dan browser end-to-end masih perlu
validasi terpisah sebelum production.

## Isolasi Midtrans pada Automated Test

`phpunit.xml` memaksa konfigurasi berikut:

```xml
<env name="PAYMENT_GATEWAY" value="mock" force="true"/>
```

Karena itu, automated test tidak boleh membuat transaksi, mengecek status, atau
mengirim refund ke Midtrans Sandbox. Test webhook tetap memverifikasi kontrak
signature Midtrans dengan server key khusus test:

```text
SHA512(order_id + status_code + gross_amount + server_key)
```

Keberhasilan suite hanya membuktikan integrasi internal dan kontrak payload. Koneksi
nyata ke Midtrans Sandbox, QRIS, callback publik, dan refund provider harus diuji
terpisah melalui tunnel atau environment staging.

## Endpoint Webhook

Notification URL Midtrans yang aktif:

```text
POST /api/webhooks/payment
```

Endpoint bersifat publik agar dapat dipanggil Midtrans, tetapi dilindungi oleh:

- rate limiter bernama `webhook`;
- validasi field wajib;
- verifikasi `signature_key` menggunakan `hash_equals` atau perbandingan signature
  yang ekuivalen;
- pemrosesan payment yang idempotent pada action domain.

## Menjalankan Validasi

```bash
# Seluruh unit dan feature test
php artisan test

# Build TypeScript dan frontend production
npm run build

# Periksa route aplikasi dan middleware
php artisan route:list

# Periksa status migration database aktif
php artisan migrate:status
```

Jangan menulis klaim "semua test lulus" di README atau dokumen portfolio sebelum
perintah tersebut benar-benar dijalankan pada revision yang akan dipublikasikan.
