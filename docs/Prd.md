# Product Requirements Document

## Metadata

- Produk: Srawuna
- Versi: 1.2.1
- Diperbarui: 28 Juli 2026
- Status: Design blueprint, implementasi belum dimulai
- Catatan revisi: menyelaraskan promo guard, organizer refund request, order
  cancellation, retention scan, dan akses hybrid

Dokumen terkait:

- [Architecture.md](./Architecture.md)
- [Design.md](./Design.md)
- [Rules.md](./Rules.md)
- [Schema.md](./Schema.md)

## 1. Ringkasan Produk

Srawuna adalah platform web untuk membuat event, menjual tiket, menerima
pembayaran, menerbitkan tiket QR, menjalankan check-in realtime, dan mengekspor
laporan. Produk melayani tiga role global:

- Admin platform
- Organizer
- Peserta

Petugas check-in bukan role global keempat. Aksesnya diberikan untuk event tertentu
melalui penugasan organizer.

## 2. Masalah yang Diselesaikan

Organizer kecil dan menengah sering memakai formulir, transfer bank, spreadsheet,
dan scanner yang terpisah. Akibatnya, kuota sulit direkonsiliasi, pembayaran rawan
diproses ganda, tiket mudah tertukar, dan angka kehadiran terlambat diketahui.

Srawuna menyatukan alur tersebut dengan transaksi yang dapat diaudit dan satu
sumber data untuk penjualan sampai check-in.

## 3. Tujuan

1. Organizer dapat menerbitkan event dan beberapa jenis tiket.
2. Peserta dapat membeli dan menerima tiket tanpa proses manual.
3. Sistem tidak menjual tiket melewati kapasitas.
4. Webhook pembayaran aman dan idempotent.
5. Satu QR hanya dapat menghasilkan satu check-in valid.
6. Organizer melihat check-in secara realtime.
7. Admin dapat mengatur komisi platform dan override per organisasi.
8. Dashboard dan export memakai definisi finansial yang sama.
9. Order gratis menyelesaikan inventori dan menerbitkan tiket tanpa payment.
10. Payment terlambat tidak menerbitkan tiket dan dikembalikan penuh.

## 4. Persona

### Peserta

Mencari event, melakukan checkout, membayar, membuka ticket wallet, dan menunjukkan
QR saat masuk.

### Organizer

Mengelola organisasi, event, tiket, promo, pesanan, petugas, check-in, dan laporan.

### Admin

Memverifikasi organisasi, memoderasi event, mengelola kategori, mengatur komisi
default dan override, menangani refund, serta menelusuri audit.

## 5. Sasaran Keberhasilan

- Tidak ada overselling akibat request bersamaan.
- Tidak ada tiket yang diterbitkan dua kali untuk unit order yang sama.
- Tidak ada dua check-in valid untuk tiket yang sama.
- 95% tiket tampil di ticket wallet maksimal 60 detik setelah webhook paid atau
  free order selesai.
- Validasi QR p95 di bawah 2 detik pada koneksi normal.
- Selisih dashboard dan export untuk filter yang sama adalah nol.
- Job kritis memiliki tingkat keberhasilan minimal 99% setelah retry.

## 6. Ruang Lingkup MVP

### Akun dan Organisasi

- Registrasi, login, verifikasi email, dan reset password.
- Role admin, organizer, dan participant.
- Satu user dapat memiliki beberapa role.
- Organisasi dan keanggotaan tim.
- Verifikasi, penolakan, dan suspend organisasi.

### Event

- Event offline dan hybrid.
- Draft, preview, review admin, publish, cancel, dan selesai.
- Judul, deskripsi, kategori, banner, jadwal, timezone, venue, syarat, dan kebijakan
  refund.
- Venue disimpan sebagai snapshot pada event. Reusable venue belum diperlukan.
- Event hybrid menyimpan online URL dan access instruction terenkripsi. Akses hanya
  diberikan melalui Ticket Wallet privat setelah server memverifikasi pemilik,
  order paid, dan tiket aktif.

### Ticketing dan Inventori

- Beberapa ticket type per event.
- Tiket gratis dan berbayar.
- Harga, kuota, periode penjualan, benefit, serta batas pembelian.
- Reservation stok selama checkout.
- Promo fixed atau percentage sebagai fitur Should setelah core MVP. Model schema
  tetap menjadi target-state, tetapi migration promo tidak dibuat pada milestone
  awal.

### Commerce

- Satu event per order.
- Data setiap pemegang tiket disimpan sebelum payment session dibuat.
- Snapshot harga dan komisi pada order.
- Payment gateway melalui interface adapter.
- Adapter sandbox provider dan adapter dummy/manual untuk demo lokal.
- Signature verification, receipt-first idempotent webhook, dan rekonsiliasi status.
- Payment session tidak melewati expiry order.
- Action khusus untuk menyelesaikan order gratis.
- Full refund manual oleh admin; partial refund di luar MVP.
- Order pending otomatis expired saat melewati `expires_at` atau dapat dibatalkan
  sendiri oleh peserta. Organizer tidak dapat membatalkan order.

### Tiket dan Check-in

- Satu tiket per unit yang dibeli.
- QR dengan public ID dan secret acak.
- Secret disimpan sebagai hash.
- Ticket wallet dan PDF private.
- Scanner kamera serta fallback kode manual.
- Check-in realtime dan pencegahan duplikasi.
- Scan di luar window hanya membuat check-in attempt, bukan check-in valid.
- Check-in attempt disimpan 90 hari setelah event berakhir; check-in valid tetap
  disimpan.

### Dashboard dan Export

- Gross sales, discount, participant fee, customer refund, platform commission net,
  dan organizer net.
- Penjualan per waktu dan ticket type.
- Tiket terjual, tersedia, dan hadir.
- Export CSV/XLSX serta ringkasan PDF melalui queue.

### Komunikasi

- Email verifikasi, status order, tiket, perubahan event penting, dan hasil export.
- Notification center dalam aplikasi tidak termasuk MVP.

## 7. Di Luar Ruang Lingkup MVP

- Payout otomatis atau split payment ke organizer.
- Partial refund dan refund per tiket.
- Reusable venue catalog.
- Aplikasi mobile native.
- Seat map dan kursi bernomor.
- Transfer tiket.
- Waiting list.
- Dynamic pricing.
- Check-in offline penuh.
- Multi-currency.
- Tax engine.
- Sistem afiliasi.
- In-app notification center.

Payout sengaja tidak dimodelkan pada MVP. Laporan menghitung organizer net sebagai
dasar rekonsiliasi, sedangkan pembayaran ke organizer dilakukan di luar sistem.

## 8. Kebutuhan Fungsional

| ID | Kebutuhan | Prioritas |
|---|---|---|
| FR-001 | User dapat registrasi, login, dan verifikasi email | Must |
| FR-002 | Admin dapat memverifikasi organisasi | Must |
| FR-003 | Admin dapat mengatur komisi default dan override organisasi | Must |
| FR-004 | Organizer dapat membuat dan mengirim event untuk review | Must |
| FR-005 | Admin dapat menyetujui atau menolak event | Must |
| FR-006 | Organizer dapat mengatur ticket type dan kuota | Must |
| FR-007 | Sistem menahan kuota dalam transaksi database | Must |
| FR-008 | Sistem membuat payment melalui adapter provider | Must |
| FR-009 | Sistem menyimpan receipt unik sebelum memproses webhook secara idempotent | Must |
| FR-010 | Sistem menerbitkan tiket QR setelah order paid atau free order selesai | Must |
| FR-011 | Petugas yang ditugaskan dapat memindai tiket | Must |
| FR-012 | Sistem menolak check-in ganda | Must |
| FR-013 | Monitor check-in berubah secara realtime | Must |
| FR-014 | Organizer dapat mengekspor laporan | Must |
| FR-015 | Admin dapat memproses refund | Should |
| FR-016 | Organizer dapat membuat kode promo | Should |
| FR-017 | Sistem mengirim tiket dan status penting melalui email | Should |
| FR-018 | Sistem menyimpan satu attendee per unit sebelum payment | Must |
| FR-019 | Sistem menyelesaikan free order tanpa payment provider | Must |
| FR-020 | Sistem merefund penuh late payment tanpa menerbitkan tiket | Must |
| FR-021 | Scheduler memperbaiki ticket issuance yang tertinggal | Must |
| FR-022 | Organizer dapat mengajukan full refund untuk order event miliknya | Should |

## 9. Acceptance Criteria Kritis

### Membuat Order

- Ticket type masih aktif dan berada dalam periode penjualan.
- Semua ticket type dikunci dengan urutan ID konsisten.
- Reservation default berlaku 15 menit.
- Dua checkout tidak dapat mengambil unit terakhir secara bersamaan.
- Jika fase promo telah diaktifkan, promo direservasi dalam transaction yang sama
  dan maksimal satu per order.
- Satu attendee valid tersedia untuk setiap unit.
- Harga, participant fee, dan komisi disimpan sebagai snapshot pada order.
- Participant fee dihitung sekali setelah discount dengan pembulatan ke bawah.
- Order pending menjadi expired otomatis setelah `expires_at`.
- Peserta dapat membatalkan order miliknya selama masih pending. Organizer tidak
  dapat membatalkan order; order paid hanya diselesaikan melalui full refund.
- Pembatalan participant tidak meminta atau menyimpan alasan karena sumber
  transisinya selalu participant pemilik order.

### Menyelesaikan Free Order

- `grand_total` harus nol dan order belum expired.
- `CompleteFreeOrder` memindahkan reservation ke sold tanpa membuat payment.
- Promo reserved dipindahkan ke redeemed dalam transaction yang sama.
- Action idempotent dan ticket issuance dipanggil setelah commit.

### Memproses Payment

- Redirect browser tidak menandai order sebagai paid.
- Signature dan nominal webhook diverifikasi.
- Receipt provider event disimpan lebih dahulu dengan unique constraint.
- Provider event yang sama hanya memberi efek satu kali.
- Payment paid mengonversi reservation dan order dalam satu transaksi.
- Session payment berakhir paling lambat pada `orders.expires_at`.
- Payment setelah expiry tidak mengonversi inventori, tidak menerbitkan tiket, dan
  memulai full refund idempotent dengan source system.
- Ticket issuance dipanggil setelah commit.

### Menerbitkan Tiket

- Jumlah tiket sama dengan quantity order item.
- Kombinasi order item dan unit sequence unik.
- QR tidak berisi primary key mentah.
- Ticket wallet tetap dapat dipakai jika email PDF gagal.
- Scheduled repair menerbitkan kembali unit yang hilang tanpa menduplikasi tiket.

### Mengajukan Refund

- Organizer dengan effective capability `refund.request` dapat mengajukan full
  refund untuk order paid pada event organisasinya. Capability tersebut tersedia
  secara default untuk member role owner, admin, dan finance.
- Request wajib memiliki reason dan masuk status `requested`.
- Admin menyetujui atau menolak request sebelum provider refund dipanggil.
- Order dengan tiket checked-in ditolak dari alur refund biasa.
- Peserta melihat status refund, tetapi tidak membuat refund request pada MVP.

### Check-in

- Semua scanner, termasuk admin, hanya dapat mengakses event yang ditugaskan.
- Check-in selalu menyimpan `event_staff_id`.
- Tiket harus aktif dan sesuai event.
- Tepat satu dari dua scan bersamaan dapat berhasil.
- Broadcast realtime dilakukan setelah commit.
- Scan sebelum atau sesudah window menghasilkan `outside_window`, tidak membuat
  `check_ins`, dan tetap dicatat pada `check_in_attempts`.

### Export

- Data selalu dibatasi pada organisasi pengguna.
- Filter dan actor disimpan.
- File private dan kedaluwarsa.
- Formula sama dengan dashboard.
- Gross historical memakai `paid_at IS NOT NULL`, bukan hanya status paid.

## 10. Kebutuhan Nonfungsional

### Keamanan

- Policy dan ownership check untuk semua resource organizer.
- Secret payment tidak masuk repository atau log.
- File private memakai temporary signed URL.
- QR secret, password, dan payload webhook penuh tidak dicatat.
- Endpoint login, checkout, webhook, dan scan memiliki rate limit.

### Reliabilitas

- Payment, ticket issuance, release reservation, dan check-in idempotent.
- Queue job memiliki timeout, retry, backoff, dan failed-job monitoring.
- Scheduler setiap menit memperbaiki webhook receipt, free order, ticket issuance,
  dan status event yang tertinggal.
- Realtime bukan sumber kebenaran; client refetch setelah reconnect.

### Performa

- Query daftar memakai pagination server-side.
- Email, PDF, dan export berjalan melalui queue.
- Dashboard berat dapat memakai cache singkat atau read model.

### Audit

Untuk implementasi portfolio pertama, audit diprioritaskan pada:

1. Refund.
2. Publish atau reject event.
3. Admin override.
4. Rotasi QR.

Aksi lain tetap dirancang extendable, tetapi tidak menjadi blocker demo awal.

## 11. Risiko

| Risiko | Mitigasi |
|---|---|
| Overselling | Row lock, counter constraint, dan concurrency test |
| Webhook duplicate | Provider event unique dan idempotent action |
| Proses mati setelah receipt | Receipt disimpan sebelum settlement dan direpair scheduler |
| Payment setelah expiry | Batas session pada order expiry dan full refund tanpa tiket |
| Free order tertinggal | `CompleteFreeOrder` idempotent dan scheduled repair |
| Ticket issuance hilang | Unique unit sequence dan scheduled repair |
| Promo overuse | Lock promotion serta counter reserved/redeemed dalam transaction |
| QR disalin | First valid check-in wins dan secret dapat dirotasi |
| Komisi berubah | Rate dan nominal disnapshot pada order |
| Realtime terputus | Reconnect lalu refetch state server |
| Export berat | Queue, chunk query, dan file expiry |
| Akses lintas organizer | Scoped query, policy, dan authorization test |

## 12. Milestone

1. Foundation: auth, role, organisasi, komisi, policy.
2. Catalog: event, ticket type, inventori, moderasi.
3. Commerce: checkout, reservation, dummy payment, provider sandbox.
4. Fulfillment: tiket, QR, email, scanner, check-in realtime.
5. Insight: dashboard, export, audit prioritas, observability.

Untuk demo pertama, realtime hanya diwajibkan pada check-in. Dashboard penjualan
dapat memakai refetch sampai milestone berikutnya.

Promo tetap berstatus Should. Migration dan implementasinya dimulai setelah alur
core event, inventory, order, payment, ticket, dan check-in stabil.

## 13. Open Questions

- Apakah participant fee perlu ditampilkan terpisah atau diserap ke harga tiket?
- Setelah MVP, apakah pencatatan payout manual memberi nilai cukup sebelum integrasi
  payout otomatis?

## 14. Definition of Done

Fitur selesai jika acceptance criteria, authorization, migration, dan test kritis
lulus. Jalur gagal dan duplicate harus ditangani, log tidak memuat secret, dan
dokumentasi terkait diperbarui. Semua public ID memakai UUID dan setiap foreign key
memiliki aturan `ON DELETE` eksplisit sesuai [Schema.md](./Schema.md).
