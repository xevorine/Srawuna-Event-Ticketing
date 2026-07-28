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
| 2 | `feat/organizations` | Organisasi, member role, effective capability, verification, commission override | 1 |
| 3 | `feat/events-catalog` | Kategori, event lifecycle, venue snapshot, moderation | 2 |
| 4 | `feat/ticket-inventory` | Ticket type, kapasitas, counter sold/reserved | 3 |
| 5 | `feat/orders-reservations` | Checkout, order item, attendee, reservation, expire dan cancel pending | 1, 4 |
| 6 | `feat/payments` | Adapter pembayaran, free order, payment attempt, receipt-first webhook, rekonsiliasi | 5 |
| 7 | `feat/ticketing-wallet` | Issue ticket, QR, PDF, wallet privat, akses hybrid | 6 |
| 8 | `feat/refunds` | Request organizer, review admin, full refund, late-payment refund | 6, 7 |
| 9 | `feat/checkin-realtime` | Event staff, scanner, attempt log, duplicate guard, Reverb monitor | 3, 7 |
| 10 | `feat/sales-dashboard` | Metrik penjualan, komisi, refund, dan kehadiran | 8, 9 |
| 11 | `feat/report-exports` | Export asynchronous, private file, retention | 10 |
| 12 | `feat/transactional-email` | Email payment, tiket, refund, dan reminder | 6, 7, 8 |
| 13 | `chore/security-observability` | Audit, rate limit, scheduler, repair jobs, retention, logging | 8, 9, 11 |
| 14 | `feat/promotions` | Promotion, redemption, usage limit, integrasi checkout | Core MVP selesai |

Migration, model, policy, action, UI, dan feature test untuk satu perilaku tetap berada
pada branch yang sama. Contohnya, tabel `refunds`, `RequestRefund`,
`ReviewRefundRequest`, halaman antrean refund, dan test workflow dikerjakan pada
`feat/refunds`.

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
git remote add origin https://github.com/OWNER/REPOSITORY.git
git push -u origin main
```

Jangan memasukkan token, secret provider, atau isi `.env` ke remote.
