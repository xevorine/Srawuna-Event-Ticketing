# Aturan Bisnis

## Metadata

- Versi: 1.2.1
- Diperbarui: 28 Juli 2026
- Catatan revisi: menetapkan semantik cancel/expired, organizer refund request,
  retention attempt, dan akses hybrid privat

[Schema.md](./Schema.md) adalah implementasi data dari aturan di dokumen ini.

## 1. Konvensi

- Waktu disimpan dalam UTC dan ditampilkan menurut timezone event.
- Uang disimpan sebagai integer dalam unit mata uang terkecil.
- MVP hanya menggunakan IDR.
- Semua `public_id` memakai UUID. Primary key internal tidak pernah diekspos.
- Data finansial, tiket, check-in, webhook, dan audit tidak dihapus permanen.
- State final hanya berubah melalui action bisnis yang terdokumentasi.

## 2. Role dan Permission

Role global:

- `admin`
- `organizer`
- `participant`

Petugas check-in adalah assignment event, bukan role global.

| Aksi | Admin | Organizer | Peserta | Petugas |
|---|---:|---:|---:|---:|
| Verifikasi organisasi | Ya | Tidak | Tidak | Tidak |
| Kelola komisi | Ya | Tidak | Tidak | Tidak |
| Membuat event | Tidak | Sesuai organisasi | Tidak | Tidak |
| Membeli tiket | Ya | Ya | Ya | Ya |
| Melihat order event | Override ter-audit | Sesuai permission | Milik sendiri | Tidak |
| Scan tiket | Jika ditugaskan | Jika ditugaskan | Tidak | Event yang ditugaskan |
| Refund | Proses | Request | Tidak | Tidak |
| Export | Override ter-audit | Sesuai permission | Tidak | Tidak |

Override admin membutuhkan reason dan audit log. Scan tidak memiliki admin
override: setiap scanner, termasuk admin, wajib memiliki assignment `event_staff`
aktif untuk event tersebut.

Permission organisasi memakai effective capability, bukan perbandingan
`member_role` secara langsung. Role menjadi baseline dan boolean pada
`organization_members.permissions` menjadi override granular. Untuk capability
`refund.request`, baseline bernilai true bagi owner, admin, dan finance serta false
bagi event_manager, checkin_manager, dan viewer. Owner selalu memiliki seluruh
capability dan tidak dapat dikurangi melalui override.

## 3. Organisasi

Status:

```text
pending -> approved
pending -> rejected
approved -> suspended
suspended -> approved
rejected -> pending
```

Aturan:

1. Hanya organisasi approved yang dapat mengirim event untuk review.
2. Suspend menghentikan event baru dan payment session baru, tetapi tidak menghapus
   tiket yang telah dibayar.
3. Owner tidak dapat dihapus sebelum ada pengganti.
4. `commission_rate_bps` organisasi adalah override opsional.
5. Jika override null, order memakai default pada platform settings.
6. Perubahan komisi hanya berlaku untuk order baru.

## 4. Komisi dan Biaya

`basis point` dipakai agar rate tidak menggunakan floating point:

```text
100 basis points = 1%
```

Definisi:

- `participant_fee_total`: biaya layanan yang dibayar peserta, bila fitur aktif.
- `platform_commission_total`: komisi yang dipotong dari pendapatan organizer.
- `payment_processing_total`: biaya provider, belum dimodelkan pada MVP.

Formula:

```text
fee_base = max(0, subtotal - discount_total)

participant_fee_total =
    participant_fee_enabled
    ? floor(fee_base * participant_fee_rate_bps / 10000)
    : 0

platform_commission_total =
    floor(fee_base * commission_rate_bps / 10000)

grand_total = fee_base + participant_fee_total

platform_commission_net =
    platform_commission_total - commission_reversal_total

organizer_net =
    subtotal - discount_total - ticket_refund_total - platform_commission_net

platform_revenue =
    participant_fee_total - participant_fee_refund_total
    + platform_commission_net
```

Aturan:

1. Default commission rate diatur admin.
2. Admin dapat memberi override per organisasi.
3. Rate efektif dan nominal komisi disnapshot pada order.
4. Mengubah rate tidak menghitung ulang order lama.
5. Rate berada pada rentang 0 sampai 10000 bps.
6. Semua perubahan default atau override wajib diaudit.
7. Komisi tidak ditambahkan ke nilai yang dibayar peserta.
8. Participant fee dan platform commission tidak boleh memakai nama kolom yang sama.
9. Reversal komisi dihitung proporsional terhadap nilai tiket yang direfund, bukan
   terhadap participant fee.
10. Participant fee dan komisi dihitung satu kali pada tingkat order setelah seluruh
    discount, bukan dibulatkan per item.
11. `floor` berarti integer division ke bawah dalam unit mata uang terkecil. MVP
    tidak memakai floating point atau pembulatan half-up.
12. Karena MVP hanya memiliki full refund, refund sukses mereversal seluruh
    `platform_commission_total`.
13. Jika participant fee nonaktif, snapshot `participant_fee_rate_bps` dan
    `participant_fee_total` pada order sama-sama nol.

## 5. Event

Status:

```text
draft -> pending_review -> published -> sales_closed -> ongoing -> completed
draft -> cancelled
pending_review -> draft
pending_review -> cancelled
published -> cancelled
sales_closed -> cancelled
ongoing -> cancelled
```

Publish checklist:

- Organisasi approved.
- Judul, deskripsi, kategori, banner, venue, dan timezone tersedia.
- Event hybrid memiliki online URL dan access instruction.
- Waktu selesai setelah waktu mulai.
- Minimal satu ticket type aktif.
- Periode penjualan valid.
- Syarat dan refund policy tersedia.

Event yang sudah memiliki order paid tidak dapat dihapus. Perubahan jadwal, venue,
atau refund policy setelah penjualan harus diaudit dan dikirim melalui email.

Venue di-embed ke event pada MVP karena satu event hanya memiliki satu venue dan
belum ada requirement reuse. Pemisahan ke tabel `venues` menunggu kebutuhan nyata.
Online URL dan access instruction event hybrid bersifat privat dan disimpan
terenkripsi. Akses hanya melalui halaman Ticket Wallet privat. Sebelum dekripsi,
server wajib memverifikasi bahwa user adalah `owner_user_id`, order berstatus paid,
dan tiket berstatus active. Email, PDF, dan QR hanya memuat tautan ke wallet dan
tidak pernah memuat URL meeting mentah.

Scheduler mengevaluasi transisi berbasis waktu setiap menit agar `sales_closed`,
`ongoing`, dan `completed` tidak tertinggal sampai proses harian.

## 6. Ticket Type dan Inventori

```text
available = capacity - sold_quantity - reserved_quantity
```

1. Capacity lebih dari nol dan price tidak negatif.
2. `sales_start_at < sales_end_at <= event_start_at`.
3. Batas pembelian default 10 per ticket type per order.
4. Ketersediaan diperiksa dalam database transaction.
5. Ticket type dikunci dalam urutan ID konsisten.
6. `reserved_quantity + sold_quantity <= capacity`.
7. Sold out adalah nilai turunan.

## 7. Reservation

```text
active -> converted
active -> released
```

1. Durasi default 15 menit.
2. Server menentukan `expires_at`.
3. Satu reservation untuk satu order item.
4. Convert dan release idempotent.
5. Order expired melepaskan counter reservation.
6. Payment session tidak boleh memiliki `expires_at` setelah `orders.expires_at`.
7. Payment yang tetap tiba setelah order expired atau reservation dilepas tidak
   mengonversi inventori dan tidak menerbitkan tiket.
8. Late payment dicatat sebagai settlement, lalu diproses sebagai full refund
   idempotent dengan `source = system` dan reason `late_payment_after_expiry`.

## 8. Order

```text
pending_payment -> paid
pending_payment -> expired
pending_payment -> cancelled
paid -> refunded
expired -> refunded  (hanya setelah late payment berhasil direfund)
```

1. Satu order hanya memuat satu event.
2. Harga, promo, fee, dan komisi disimpan sebagai snapshot.
3. Satu baris `order_item_attendees` wajib tersedia untuk setiap unit sebelum
   payment session dibuat atau free order diselesaikan.
4. Order gratis diselesaikan oleh action idempotent `CompleteFreeOrder`: reservation
   dipindahkan ke sold, promo dipindahkan ke redeemed, order ditandai paid, lalu
   tiket diterbitkan setelah commit.
5. Order gratis tidak memiliki payment atau payment session.
6. Beberapa payment attempt boleh dibuat, tetapi hanya satu settlement diterima.
7. Payment kedua yang ternyata berhasil masuk rekonsiliasi, diproses full refund,
   dan tidak menerbitkan tiket tambahan. Order paid serta tiket pertamanya tidak
   berubah.
8. Order paid tidak kembali menjadi pending.
9. Order expired tidak dibuka ulang. Late payment hanya menambahkan fakta settlement
   dan berakhir sebagai refunded setelah refund sukses.
10. `paid_at` diisi saat dana dikonfirmasi atau saat free order selesai, lalu tidak
    pernah dikosongkan ketika status menjadi refunded.
11. `expired` ditetapkan otomatis ketika order masih `pending_payment` dan waktu
    server telah melewati `expires_at`.
12. `cancelled` hanya terjadi ketika peserta membatalkan order miliknya yang masih
    `pending_payment`. Pembatalan melepaskan reservation dan promo reserved secara
    idempotent.
    Alasan tidak diminta atau disimpan pada MVP karena actor dan sumber transisi
    selalu participant pemilik order.
13. Organizer tidak dapat membatalkan order peserta.
14. Order paid diselesaikan melalui full refund, bukan transisi ke cancelled.
15. Pembatalan event adalah workflow terpisah yang dapat membuat refund, tetapi tidak
    mengubah makna status cancelled pada order.

## 9. Payment

```text
pending -> paid
pending -> failed
pending -> expired
paid -> refunded
```

1. Redirect browser bukan bukti payment final.
2. Webhook harus memiliki signature valid.
3. Provider event ID unik.
4. Nominal dan currency harus cocok.
5. Setelah signature valid, receipt `payment_webhook_events` harus di-insert dan
   di-commit lebih dahulu dengan unique `(provider, provider_event_id)`.
6. Duplicate receipt yang sudah processed membalas sukses tanpa efek ulang. Receipt
   `received` atau `failed_retryable` dapat dilanjutkan kembali secara idempotent.
7. Perubahan payment, order, reservation, promo counter, dan status receipt dilakukan
   dalam transaction settlement setelah receipt tersimpan.
8. Ticket issuance atau full refund dipanggil setelah commit.
9. Scheduler memperbaiki receipt valid yang tertinggal sebelum status processed.
10. Adapter dummy/manual hanya aktif pada local, test, atau demo yang dikonfigurasi.
11. Adapter dummy melewati jalur domain yang sama, bukan mengubah order langsung.

## 10. Tiket

```text
active -> checked_in
active -> void
active -> refunded
checked_in -> void
```

1. Satu unit order item menghasilkan satu tiket.
2. `(order_item_id, unit_sequence)` unik.
3. QR berisi public ID dan secret berentropi tinggi.
4. Database menyimpan hash secret.
5. Rotasi QR menaikkan version dan membatalkan secret lama.
6. Ticket code manusia tetap harus divalidasi server.
7. Tiket void atau refunded tidak dapat check-in.
8. PDF bukan sumber kebenaran.
9. Nama dan email tiket disalin dari `order_item_attendees` saat issuance.
10. Repair terjadwal menjalankan issuance idempotent untuk order paid yang jumlah
    tiketnya kurang dari total quantity.

## 11. Check-in

Hasil scan:

- `valid`
- `duplicate`
- `wrong_event`
- `not_found`
- `void`
- `refunded`
- `not_authorized`
- `outside_window`

Aturan:

1. MVP hanya memiliki satu check-in valid per tiket.
2. Window default dibuka 120 menit sebelum event dan ditutup 240 menit sesudahnya.
3. Assignment, event, tiket, dan QR diverifikasi server.
4. Unique constraint pada `check_ins.ticket_id`.
5. Dua scan bersamaan menghasilkan satu valid dan satu duplicate.
6. Broadcast setelah transaction commit.
7. `check_in_attempts` merekam hasil minimum untuk audit dan metric.
8. Undo check-in bukan MVP.
9. `event_staff_id` wajib untuk check-in dan attempt. Admin harus ditugaskan sebagai
   event staff sebelum menggunakan scanner.
10. Hasil `outside_window` tidak membuat row `check_ins`; hanya membuat
    `check_in_attempts`.
11. Check-in attempt disimpan sampai 90 hari setelah `events.ends_at`, lalu dihapus
    oleh scheduled job harian.
12. Row `check_ins` yang valid tidak ikut dalam purge attempt dan mengikuti kebijakan
    retensi data operasional utama.

## 12. Promo

Promo adalah fitur Should setelah core MVP. Aturan berikut adalah target-state dan
baru berlaku ketika migration serta modul promo diaktifkan.

1. Tipe promo fixed atau percentage.
2. Percentage berada pada 1 sampai 100.
3. Fixed discount tidak melebihi subtotal eligible.
4. Promo dapat dibatasi waktu, ticket type, total penggunaan, dan per user.
5. Promo tidak dapat digabung pada MVP.
6. Kelayakan diperiksa ulang saat order dibuat.
7. Kode dinormalisasi uppercase.
8. `promotion_redemptions.order_id` unik sehingga satu order tidak dapat memiliki
   lebih dari satu promo.
9. Pembuatan order mengunci promotion, menambah `reserved_count`, dan membuat
   redemption berstatus reserved dalam transaction yang sama dengan reservation
   inventori.
10. Payment settlement atau `CompleteFreeOrder` memindahkan counter dari reserved ke
    redeemed dalam transaction yang sama.
11. Expire atau cancel order melepaskan promo reserved dalam transaction release.
12. Full refund tidak mengurangi `redeemed_count`; penggunaan tetap menjadi fakta
    historis.

## 13. Refund

```text
requested -> approved -> processing -> succeeded
requested -> rejected
processing -> failed
failed -> processing
```

1. Refund tidak boleh melebihi nilai yang belum direfund.
2. `source` hanya bernilai `organizer`, `platform_admin`, atau `system`. Nilai ini
   merekam pihak yang menginisiasi refund, bukan aktor yang menyetujui atau
   memprosesnya, dan tidak berubah sepanjang lifecycle refund.
3. Organizer dengan effective capability `refund.request` dapat membuat full refund
   request untuk order paid milik organisasinya. Request memakai
   `source = organizer`, `status = requested`, `requested_by` user organizer, dan
   reason wajib.
4. Admin dapat menolak request menjadi rejected atau menyetujuinya menjadi approved
   sebelum status processing. Approval request organizer tidak mengubah `source`;
   admin penyetuju dicatat pada `approved_by`.
5. Refund yang dibuat langsung oleh admin memakai `source = platform_admin`,
   `requested_by` admin, reason wajib, dan dapat dimulai dari approved.
6. Refund dengan source system memiliki `requested_by = null`. Detail pemicu seperti
   `late_payment_after_expiry` atau `duplicate_payment` disimpan pada `reason`.
7. Peserta tidak membuat refund request pada MVP; peserta hanya dapat melihat
   statusnya.
8. Request provider memakai idempotency key.
9. MVP hanya mendukung satu full refund per settled payment; partial refund dan
   `refund_items` berada di luar MVP.
10. Nilai full refund sama dengan `orders.grand_total`.
11. Semua tiket order menjadi refunded setelah refund sukses.
12. Order yang memiliki tiket checked-in tidak melalui refund biasa.
13. Refund sukses mengubah laporan tanpa mengubah snapshot komisi awal order.
14. Refund memisahkan nilai tiket, participant fee, dan commission reversal.
15. Full refund mereversal seluruh `platform_commission_total`.
16. Late payment memakai flow full refund yang sama, tetapi tidak pernah memiliki
    tiket untuk diubah.
17. Refund untuk duplicate settlement hanya mengubah payment attempt duplikat;
    status order, tiket, dan aggregate refund order utama tetap tidak berubah.
    Refund memakai `source = system` dan reason `duplicate_payment`.

Komponen full refund:

```text
ticket_amount = subtotal - discount_total
participant_fee_amount = participant_fee_total
commission_reversal_amount = platform_commission_total
amount = ticket_amount + participant_fee_amount = grand_total
```

## 14. Dashboard dan Laporan

- Gross sales: subtotal order dengan `paid_at IS NOT NULL`.
- Discount: diskon order dengan `paid_at IS NOT NULL`.
- Participant fee: biaya order dengan `paid_at IS NOT NULL`.
- Customer refund: ticket refund dan participant fee refund yang succeeded.
- Platform commission net: snapshot komisi dikurangi commission reversal.
- Organizer net: gross - discount - ticket refund - platform commission net.
- Platform revenue: participant fee net refund + platform commission net.
- Tickets sold: tiket terbit yang statusnya bukan refunded atau void.
- Attendance: check-in valid.

Dashboard dan export harus memakai query definition yang sama. Filter waktu tampil
dalam timezone event dan dihitung dengan boundary UTC. Query historis tidak boleh
memakai `status = 'paid'` karena order refunded tetap termasuk gross dan diimbangi
oleh metrik refund.

## 15. Audit Prioritas

Implementasi pertama wajib mengaudit:

- refund
- publish/reject event
- admin override
- rotasi QR
- perubahan komisi

Format minimal: actor, action, subject, waktu, request ID, before/after yang disaring,
dan reason jika diperlukan.

## 16. Privasi dan Retensi

- Nomor kartu tidak pernah disimpan.
- QR secret, password, token, dan payload webhook penuh tidak masuk log.
- Tiket PDF dan export private.
- Export default kedaluwarsa 24 jam.
- Penghapusan akun memakai anonimisasi tanpa merusak catatan finansial.

## 17. Default Konfigurasi

| Konfigurasi | Default |
|---|---:|
| Reservation | 15 menit |
| Batas pembelian | 10 tiket |
| Check-in dibuka | 120 menit sebelum mulai |
| Check-in ditutup | 240 menit setelah selesai |
| Retensi check-in attempt | 90 hari setelah event selesai |
| Export expiry | 24 jam |
| Default commission | 500 bps, dapat diubah admin |
| Dashboard cache | 30 detik |

Default commission pada seed hanya nilai pengembangan, bukan keputusan komersial
production.
