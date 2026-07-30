# Strategi Branch dan Pull Request

Dokumen ini membagi implementasi Srawuna menjadi branch yang dapat dikembangkan,
di-review, dan dipush secara terpisah.

## Model Branch

Srawuna memakai GitHub Flow:

- `main` selalu berisi blueprint atau implementasi yang sudah lolos review.
- Setiap perubahan dibuat dari `main` terbaru pada branch berumur pendek.
- Satu branch menangani satu fitur, perbaikan, atau pekerjaan teknis yang koheren.
- Perubahan masuk ke `main` melalui pull request dan squash merge.
- Branch dihapus setelah pull request selesai.

Prefix branch:

| Prefix | Penggunaan | Contoh |
|---|---|---|
| `feat/` | Fitur produk | `feat/checkin-realtime` |
| `fix/` | Perbaikan perilaku | `fix/payment-webhook-retry` |
| `chore/` | Fondasi, tooling, atau maintenance | `chore/laravel-foundation` |
| `refactor/` | Restrukturisasi tanpa mengubah perilaku | `refactor/order-actions` |
| `docs/` | Dokumentasi saja | `docs/refund-workflow` |
| `test/` | Penambahan atau perbaikan test saja | `test/order-concurrency` |

Nama setelah prefix memakai bahasa Inggris, lowercase, dan kebab-case.

## Peta Branch Implementasi

Branch dibuat saat pekerjaan dimulai, bukan sekaligus di awal. Sebuah branch harus
dibuat dari `main` setelah dependency pada kolom sebelumnya selesai di-merge.

| Urutan | Branch | Cakupan utama | Dependency |
|---:|---|---|---|
| 0 | `chore/laravel-foundation` | Scaffold Laravel, Inertia Vue, PostgreSQL, Redis, Pint, PHPStan, test runner | Blueprint |
| 1 | `feat/identity-access` | Auth, profil, global role, policy foundation | 0 |
| 1.5 | `chore/api-foundation` | Laravel Sanctum (Token Auth), Dokumentasi OpenAPI (Scramble), Rate Limiting | 1 |
| 2 | `feat/organizations` | Organisasi, member role, effective capability, verification, commission override | 1 |
| 3 | `feat/events-catalog` | Kategori, event lifecycle, venue snapshot, moderation | 2 |
| 4 | `feat/orders-reservations` | Checkout, order item, attendee, reservation, expire dan cancel pending | 3, 4.5 |
| 4.5 | `feat/ticket-inventory` | Ticket type, kapasitas, counter sold/reserved, Pre-printing | 3 |
| 5 | `feat/payments` | Adapter pembayaran, free order, payment attempt, receipt-first webhook, rekonsiliasi | 4 |
| 6 | `feat/ticketing-wallet` | Issue ticket, QR, PDF, wallet privat, akses hybrid | 5 |
| 7 | `feat/refunds` | Request organizer, review admin, full refund, late-payment refund | 5, 6 |
| 8 | `feat/checkin-realtime` | Event staff, scanner, attempt log, duplicate guard, Reverb monitor | 6, 7 |
| 9 | `feat/platform-settings` | Pengaturan komisi default dan participant fee platform | 1 |
| 10 | `feat/sales-dashboard` | Metrik penjualan, komisi, refund, dan kehadiran | 7, 8 |
| 11 | `feat/report-exports` | Export asynchronous, private file, retention | 10 |
| 12 | `feat/transactional-email` | Email payment, tiket, refund, dan reminder | 5, 6, 7 |
| 13 | `chore/security-observability` | Audit, rate limit, scheduler, repair jobs, retention, logging | 7, 8, 11 |
| 14 | `feat/promotions` | Promotion, redemption, usage limit, integrasi checkout | Core MVP selesai |
| 15 | `feat/google-oauth` | Integrasi Laravel Socialite untuk login/register dengan akun Google | 1 |

Migration, model, policy, action, dan feature test untuk satu perilaku backend tetap
berada pada branch yang sama. Halaman UI-nya dikerjakan pada branch `ui/` terpisah
setelah backend selesai di-merge ke `main`. Contohnya, tabel `refunds`, `RequestRefund`,
`ReviewRefundRequest`, dan test workflow dikerjakan pada `feat/refunds`; halaman
antrean refund dikerjakan pada `ui/admin`.

## Peta Branch Frontend (UI)

Frontend Srawuna dikerjakan dalam kelompok branch terpisah menggunakan framework **React + Vite + Tailwind CSS v4** (SPA). Proyek frontend ini menggunakan struktur dasar hasil *scaffolding* Figma Make yang berada di direktori `D:\Work\Buatkan website` dan berkomunikasi dengan backend Laravel via REST API (Sanctum).

Gunakan prefix `ui/` untuk penamaan branch UI. Branch UI dapat dikerjakan secara paralel atau setelah dependency backend-nya masuk ke `main`.
### Urutan Branch UI

| Urutan | Branch | Halaman / Layar | Dependency |
|---:|---|---|---|
| UI-0 | `ui/design-system` | Design tokens CSS, komponen dasar (Button, Badge, Input, Modal, DataTable, StatusBadge, MoneyDisplay), App Shell dan role switcher | `chore/laravel-foundation` |
| UI-1 | `ui/auth` | Login, register, lupa password, verifikasi email, profil, ganti password | `feat/identity-access`, `ui/design-system` |
| UI-2 | `ui/event-catalog` | Daftar event publik (search, filter kategori/kota/tanggal/format/harga, sort, grid banner), halaman detail event, pilih tiket (stepper, unavailable state) | `feat/events-catalog`, `feat/ticket-inventory`, `ui/design-system` |
| UI-3 | `ui/checkout-payment` | Halaman checkout (data pemesan, form per attendee, participant fee, ringkasan harga, reservation countdown, persetujuan syarat), payment status (pending, paid, failed, expired, late-payment) | `feat/orders-reservations`, `feat/payments`, `ui/auth` |
| UI-4 | `ui/ticket-wallet` | Halaman tiket saya (filter upcoming/past/inactive, card per tiket dengan QR/PDF/online-access), halaman riwayat pesanan | `feat/ticketing-wallet`, `feat/refunds`, `ui/checkout-payment` |
| UI-5 | `ui/organizer-event` | Daftar event organizer (tabel), form buat/edit event multi-step (info dasar, jadwal & venue, ticket type, media & deskripsi, kebijakan, review & publish checklist), manajemen ticket type | `feat/events-catalog`, `feat/ticket-inventory`, `ui/design-system` |
| UI-6 | `ui/organizer-operations` | Halaman operasi event (tab ringkasan, tiket, pesanan, peserta, check-in monitor, laporan), dialog ajukan full refund | `feat/refunds`, `feat/checkin-realtime`, `ui/organizer-event` |
| UI-7 | `ui/organizer-dashboard` | Dashboard organizer (KPI row, grafik penjualan, breakdown ticket type, recent orders table, alert event segera), halaman tim (assign/remove staff) | `feat/sales-dashboard`, `ui/organizer-operations` |
| UI-8 | `ui/scanner` | Halaman scanner (viewport kamera, input kode manual, flash toggle, hasil: valid/duplicate/wrong-event/void/outside-window/network-error), halaman check-in monitor (counter, feed, reconnect) | `feat/checkin-realtime`, `ui/organizer-operations` |
| UI-9 | `ui/admin` | Overview admin, verifikasi organizer, moderasi event, kategori event (CRUD), transaksi (search & timeline), manajemen refund (tab request organizer & semua refund), pengguna, pengaturan platform (commission, participant fee, formula preview) | `feat/platform-settings`, `feat/refunds`, `ui/design-system` |

### Aturan Branch UI

1. **Satu area, satu branch.** Branch UI dibatasi pada satu area fungsional (peserta,
   organizer, scanner, atau admin). Jangan mencampur halaman peserta dengan halaman
   organizer dalam satu branch.

2. **Komponen bersama di `ui/design-system`.** Semua komponen yang dipakai lebih dari
   satu branch UI didefinisikan di `ui/design-system` terlebih dahulu. Branch lain
   mengonsumsi, tidak menduplikasi.

3. **Tidak ada logika bisnis di React component.** Kalkulasi harga, validasi state, dan
   transformasi data berat diselesaikan di backend melalui API. Komponen React (UI) hanya
   bertugas untuk *data fetching*, mengelola *state* tampilan, dan merender antarmuka.

4. **State kritis menunggu konfirmasi server.** Inventori, payment, refund, komisi, dan
   check-in tidak menggunakan optimistic UI. Setiap aksi menunggu response HTTP sebelum
   memperbarui tampilan.

5. **Format konten konsisten.** Gunakan helper format: uang `Rp150.000`, tanggal
   `12 Agustus 2026`, waktu `19.30 WIB`. Enum backend tidak ditampilkan mentah;
   petakan ke label Bahasa Indonesia di layer UI.

6. **Setiap layar memiliki semua state.** Loading skeleton, empty, error, unauthorized,
   dan success state wajib ada. Toast hanya untuk hasil nonkritis.

7. **Design token tidak boleh di-hardcode.** Warna, radius, dan font hanya boleh
   diakses melalui token CSS dari `ui/design-system`, bukan nilai literal di class
   atau style binding.

8. **Responsif di empat viewport.** Verifikasi minimum: 360×800, 390×844, 768×1024,
   1440×900. Tabel menjadi list terstruktur di layar sempit; filter sekunder pindah
   ke drawer.

## Pekerjaan Paralel

Branch tanpa dependency langsung boleh berjalan paralel. Branch yang bergantung pada
perubahan yang belum masuk `main` sebaiknya menunggu dependency selesai. Stacked pull
request hanya digunakan bila sengaja disepakati; branch anak dibuat dari branch
induk dan target pull request-nya sementara diarahkan ke branch induk.

Jangan mencampur fitur hanya karena menyentuh tabel atau layar yang sama. Perubahan
lintas domain ditempatkan pada branch pemilik use case, lalu kontrak lintas domain
ditinjau pada pull request tersebut.

## Alur Harian

Membuat branch:

```bash
git switch main
git pull --ff-only
git switch -c feat/identity-access
```

Mengirim branch:

```bash
git push -u origin feat/identity-access
```

Setelah pull request di-merge:

```bash
git switch main
git pull --ff-only
git branch -d feat/identity-access
```

## Syarat Pull Request

Sebelum meminta review:

- Scope sesuai nama branch dan tidak memuat refactor yang tidak terkait.
- Migration dapat dijalankan dan di-rollback.
- Policy dan ownership check memiliki feature test.
- State transition, pembayaran, inventori, refund, dan check-in memiliki test untuk
  jalur gagal serta idempotency yang relevan.
- Pint, static analysis, unit test, dan feature test lulus.
- Dokumen blueprint diperbarui jika kontrak produk atau schema berubah.

Judul commit dan pull request memakai gaya Conventional Commits, misalnya
`feat(refunds): add organizer refund request`.

## Remote GitHub

Remote cukup dikonfigurasi sekali setelah repository GitHub tersedia:

```bash
git remote add origin https://github.com/xevorine/Srawuna---Event-Ticketing.git
git push -u origin main
```

Jangan memasukkan token, secret provider, atau isi `.env` ke remote.
