# Arsitektur Sistem

## Metadata

- Versi: 1.3.1
- Diperbarui: 2 Agustus 2026
- Pola utama: Laravel modular monolith
- Catatan revisi: sinkronisasi stack runtime, kontrak adapter Midtrans/Mock,
  isolasi payment pada test, dan snapshot hasil automated test

Kebutuhan produk berada di [Prd.md](./Prd.md), aturan state di
[Rules.md](./Rules.md), dan constraint data di [Schema.md](./Schema.md).

## 1. Ringkasan

Srawuna menggunakan modular monolith. Domain tetap berada dalam satu aplikasi dan
satu PostgreSQL agar inventori, payment, dan check-in dapat memiliki transaction
boundary yang kuat. Batas modul dijaga di kode agar pemisahan service tetap mungkin
jika beban atau ownership tim nanti membenarkannya.

## 2. Sasaran Arsitektur

- Mencegah overselling dan check-in ganda.
- Menjamin webhook serta job kritis idempotent.
- Menjaga provider payment di luar domain.
- Memisahkan pekerjaan berat ke queue.
- Menyediakan check-in realtime.
- Membatasi akses berdasarkan role, organisasi, dan event assignment.
- Menyimpan snapshot harga serta komisi untuk laporan historis.

## 3. Stack

| Area | Pilihan |
|---|---|
| Backend | Laravel 13, PHP 8.3+ |
| Runtime | PHP 8.3+ |
| Frontend | Inertia.js, Vue 3, TypeScript |
| UI | Tailwind CSS |
| Database | PostgreSQL aktif; SQLite in-memory untuk test |
| Queue, cache, session | Database driver aktif; Redis target production |
| Realtime | Log driver aktif; Laravel Reverb target production |
| File | Local aktif; S3-compatible private storage target production |
| Payment | Midtrans Snap Sandbox + `MockGatewayAdapter`; fokus awal QRIS |
| Email | Log driver aktif; transactional provider target production |
| Export | Laravel Excel dan Dompdf |
| Test | PHPUnit 12; browser test masih target |

Versi dependency dikunci di lock file ketika implementasi dimulai.

## 4. Konteks Sistem

```mermaid
flowchart LR
    Participant["Peserta"] --> App["Srawuna"]
    Organizer["Organizer"] --> App
    Admin["Admin"] --> App
    Staff["Petugas Event"] --> App

    App --> DB["PostgreSQL"]
    App --> Redis["Redis"]
    App --> Storage["Private Storage"]
    App --> Payment["Payment Gateway"]
    App --> Mail["Email Provider"]
    App --> Reverb["Reverb"]
    Payment -->|"Signed webhook"| App
    Reverb --> Browser["Authorized browser"]
```

## 5. Modul

```text
app/
  Domain/
    Identity/
    Organizations/
    Events/
    Inventory/
    Ordering/
    Payments/
    Ticketing/
    CheckIn/
    Reporting/
    Communications/
    Administration/
  Http/
  Jobs/
  Events/
  Policies/
  Providers/
```

| Modul | Tanggung jawab |
|---|---|
| Identity | Auth, role global, profil |
| Organizations | Organisasi, tim, verifikasi, override komisi |
| Events | Event, venue snapshot, kategori, moderasi |
| Inventory | Ticket type, kuota, reservation |
| Ordering | Checkout, order, snapshot harga dan komisi |
| Payments | Adapter, attempt, webhook, rekonsiliasi, refund |
| Ticketing | Issue tiket, QR, PDF, ticket wallet |
| CheckIn | Assignment, scan, check-in, attempt log |
| Reporting | Dashboard query dan export |
| Communications | Email transaksi dan reminder |
| Administration | Settings, moderation, audit, operasional |

Tidak ada in-app notification center pada MVP, sehingga modul Communications hanya
mengurus email dan template komunikasi.

## 6. Aturan Lapisan

### HTTP

- Form Request memvalidasi bentuk input.
- Policy memvalidasi role, ownership, dan assignment.
- Controller hanya memanggil action dan membentuk response.
- Rate limit diterapkan pada login, checkout, webhook, dan scan.

### Application

Use case memakai action seperti:

- `CreateOrder`
- `CompleteFreeOrder`
- `ExpireOrder`
- `CancelPendingOrder`
- `InitiatePayment`
- `HandlePaymentWebhook`
- `IssueTickets`
- `RepairMissingTickets`
- `CheckInTicket`
- `RequestRefund`
- `ReviewRefundRequest`
- `ProcessFullRefund`
- `RequestReportExport`
- `UpdateCommissionSettings`

Action menentukan transaction boundary. HTTP Request tidak masuk ke domain.

### Domain

State transition, invariant, money calculation, dan commission calculation berada di
domain. Domain tidak mengetahui payload spesifik provider.

### Infrastructure

Provider payment, storage, email, QR encoder, export writer, dan broadcaster
diimplementasikan melalui contract dan Laravel service container.

## 7. Pembuatan dan Penyelesaian Order

```mermaid
sequenceDiagram
    actor P as Peserta
    participant W as Web
    participant O as CreateOrder
    participant D as PostgreSQL
    participant G as PaymentGateway

    P->>W: Checkout
    W->>O: Validated checkout data
    O->>D: Begin transaction
    O->>D: Resolve effective commission
    O->>D: Lock ticket types
    O->>D: Lock and reserve promotion, if any
    O->>D: Snapshot fee and commission
    O->>D: Create order, items, attendees, and reservations
    O->>D: Commit
    alt Grand total greater than zero
        O->>G: Create session with expiry no later than order expiry
        G-->>W: Payment URL or token
        W-->>P: Continue payment
    else Grand total equals zero
        O->>D: CompleteFreeOrder
        W-->>P: Show completed order
    end
```

Provider eksternal tidak dipanggil selama database transaction agar lock tidak
tertahan oleh jaringan. Payment session tidak dibuat untuk order gratis dan
`payments.expires_at` tidak boleh melewati `orders.expires_at`.

Cabang promotion pada diagram adalah target-state. Selama migration dan feature
promo belum aktif, UI tidak mengirim promo dan `CreateOrder` melewati seluruh
promotion guard tanpa mengakses tabel promo.

`CompleteFreeOrder` adalah action idempotent. Action ini mengunci order,
reservation, promotion redemption, dan ticket type; memindahkan reserved ke sold;
mengubah redemption promo dari reserved menjadi redeemed; lalu menandai order paid
dengan `paid_at`. Ticket issuance didispatch setelah commit. Repair terjadwal
menjalankan action ini kembali untuk order gratis yang tertinggal.

## 8. Concurrency Inventori

Pembuatan order:

1. Mengurutkan ticket type berdasarkan ID.
2. Mengunci baris dengan `SELECT ... FOR UPDATE`.
3. Memastikan `capacity - sold - reserved` cukup.
4. Jika memakai promo, mengunci promotion dan memastikan
   `reserved_count + redeemed_count` belum melewati limit.
5. Menambah counter inventori dan promo yang direservasi.
6. Membuat order, item, attendee per unit, reservation, dan promotion redemption.
7. Commit.

Release reservation dan settlement payment mengunci resource dalam urutan yang sama
agar risiko deadlock rendah. Release juga mengurangi `promotions.reserved_count`;
settlement payment atau `CompleteFreeOrder` memindahkannya ke `redeemed_count`.

`ExpireOrder` dan `CancelPendingOrder` memakai action pelepasan reservation yang
sama dan idempotent. `ExpireOrder` berjalan otomatis setelah `expires_at`;
`CancelPendingOrder` hanya dapat dipanggil oleh participant pemilik order selama
status masih pending. Organizer tidak memiliki action cancel order. Event
cancellation berada pada workflow terpisah dan order paid ditangani melalui full
refund.

Promo adalah target-state Should setelah core MVP. Contract dan schema tetap
didokumentasikan, tetapi migration serta integrasinya tidak menjadi dependency
milestone scaffold, auth, organisasi, event, atau core order.

## 9. Komisi

Rate efektif:

```text
organization override ?? platform default
```

`FeeCalculator` menghitung sekali pada tingkat order, setelah seluruh discount:

```text
fee_base = max(0, subtotal - discount_total)
participant_fee_total =
    participant_fee_enabled
    ? floor(fee_base * participant_fee_rate_bps / 10000)
    : 0
platform_commission_total =
    floor(fee_base * commission_rate_bps / 10000)
grand_total = fee_base + participant_fee_total
```

Pembulatan selalu ke bawah ke unit mata uang terkecil dan tidak dilakukan per item.
Rate serta nominal disimpan pada order. Dashboard tidak mengambil rate organisasi
terbaru untuk menghitung order lama.

MVP hanya mendukung full refund. Refund mengembalikan seluruh `grand_total`,
membatalkan seluruh tiket order, dan mereversal seluruh snapshot komisi. Organizer
net memakai ticket refund dan commission net; participant fee refund tidak
dibebankan ke organizer.

`RequestRefund` hanya dapat dipanggil anggota organizer dengan effective capability
`refund.request` untuk order paid milik organisasinya. Action membuat refund
`source = organizer` dan `status = requested`. Nilai `source` merekam inisiator dan
tidak berubah ketika admin meninjau request; admin yang menyetujui dicatat pada
`approved_by`. `ReviewRefundRequest` hanya untuk admin dan hanya menangani refund
`source = organizer` yang masih requested: reject mengakhiri request, sedangkan
approve meneruskan ke `ProcessFullRefund`.

Refund yang diinisiasi langsung oleh admin dibuat dengan
`source = platform_admin`, dapat dimulai dari status approved, dan diteruskan
langsung ke `ProcessFullRefund` tanpa melewati `ReviewRefundRequest`. Refund otomatis
`source = system` juga melewati review manual, tetapi seluruh jalur tetap memakai
processor idempotent yang sama.

Perubahan platform default dan organization override memakai action terpisah,
policy admin, validation 0 sampai 10000 bps, dan audit log.

## 10. Payment Adapter

Contract internal:

```php
interface PaymentGatewayContract
{
    public function createTransaction(Order $order): array;
    public function verifyTransaction(string $transactionId): array;
    public function refund(
        string $transactionId,
        int $amount,
        string $idempotencyKey
    ): array;
}
```

Implementasi aktif:

- `MockGatewayAdapter`: local/test/demo tanpa network eksternal.
- `MidtransGatewayAdapter`: Midtrans Snap Sandbox atau production berdasarkan config.
- `PaymentServiceProvider`: memilih adapter melalui `services.payment_gateway` yang
  bersumber dari `PAYMENT_GATEWAY`; test memaksa nilainya menjadi `mock`.

`MidtransGatewayAdapter` membuat transaksi Snap dan mendukung refund penuh. Fokus
produk awal adalah QRIS, tetapi daftar metode pembayaran Snap belum dibatasi secara
eksplisit di payload adapter. Webhook publik memverifikasi `signature_key` dengan
SHA-512 dari `order_id + status_code + gross_amount + server_key`, lalu meneruskan
settlement ke `HandleWebhook`.

## 11. Webhook Payment

```mermaid
flowchart TD
    A["Webhook"] --> B{"Signature valid?"}
    B -- Tidak --> X["Reject dan safe log"]
    B -- Ya --> C["Insert receipt status received, then commit"]
    C --> D{"Unique provider event inserted?"}
    D -- Tidak --> E{"Already processed?"}
    E -- Ya --> F["Return success, no-op"]
    E -- Tidak --> G["Resume processing existing receipt"]
    D -- Ya --> G
    G --> H["Lock receipt, payment, order, inventory, and promo"]
    H --> I{"Order expired or reservation released?"}
    I -- Ya --> J["Record settlement; no ticket; queue full refund"]
    I -- Tidak --> K{"Amount, currency, transition valid?"}
    K -- Tidak --> L["Mark receipt retryable or terminal; commit"]
    K -- Ya --> M["Convert reservation and promo; mark paid"]
    J --> N["Mark receipt processed and commit"]
    M --> N
    N --> O["Dispatch ticket issuance or refund"]
    L --> P["Return without fulfillment"]
```

Receipt valid selalu dipersist lebih dahulu melalui insert dengan unique
`(provider, provider_event_id)` dalam transaction singkat. Transaction settlement
baru dimulai setelah receipt berhasil tersimpan. Jika proses mati di antara dua
transaction tersebut, scheduler memproses ulang receipt berstatus `received` atau
`failed_retryable`. Redirect browser hanya menampilkan status yang dibaca dari
server.

Settlement yang datang setelah order expired atau reservation dilepas tidak
mengonversi inventori, tidak mengubah promo menjadi redeemed, dan tidak menerbitkan
tiket. Sistem mencatat `paid_at`, membuat full refund idempotent dengan
`source = system` dan `reason = late_payment_after_expiry`, lalu mengubah payment
dan order menjadi refunded setelah refund sukses.

Settlement kedua untuk order yang sudah paid juga direfund penuh, tetapi tidak
mengubah status order, tiket yang sudah diterbitkan, atau aggregate refund order.
Refund tersebut memakai `source = system` dan `reason = duplicate_payment` untuk
rekonsiliasi payment attempt.

## 12. Ticket Issuance

- Satu tiket per unit order item.
- Job memiliki idempotency key berdasarkan order.
- Unique `(order_item_id, unit_sequence)` mencegah duplikasi.
- QR payload memuat public ID dan secret acak.
- Secret hanya disimpan sebagai hash.
- PDF dan email berjalan setelah tiket tersedia di wallet.
- `order_item_attendees` menjadi sumber nama dan email sebelum payment; ticket
  menyimpan snapshot penerbitannya.
- Job repair setiap menit hanya mencari order berstatus `paid` yang jumlah tiketnya
  kurang dari total quantity, lalu menjalankan `IssueTickets` kembali. Order expired
  yang menerima late payment tidak memenuhi filter ini.

## 13. Check-in Realtime

```mermaid
sequenceDiagram
    actor S as Petugas
    participant A as CheckInTicket
    participant D as PostgreSQL
    participant R as Reverb
    participant M as Monitor

    S->>A: Event ID and QR payload
    A->>D: Lock ticket
    A->>D: Validate active event_staff assignment and ticket
    A->>D: Insert unique check-in
    A->>D: Commit
    A->>R: Broadcast after commit
    R-->>M: Update attendance
    A-->>S: Valid result
```

Untuk build portfolio pertama, hanya channel check-in yang wajib realtime. Penjualan
dan status export dapat memakai polling/refetch sebelum channel lain ditambahkan.
Admin tidak memiliki jalan pintas pada action scan; admin harus memiliki assignment
`event_staff` aktif sehingga `event_staff_id` selalu terisi.

Jika validasi waktu menghasilkan `outside_window`, action hanya menulis
`check_in_attempts`, tidak menulis `check_ins`, dan tidak melakukan broadcast
kehadiran. Response membawa `checkin_opens_at` dan `checkin_closes_at` untuk UI.

## 14. Realtime Channel

Prioritas MVP:

- `private-event.{eventPublicId}.checkins`

Channel lanjutan:

- `private-organization.{organizationPublicId}`
- `private-event.{eventPublicId}.sales`
- `private-user.{userPublicId}`

Channel authorization memakai policy yang sama dengan endpoint HTTP. Reconnect
selalu diikuti refetch karena WebSocket bukan sumber kebenaran.

## 15. Queue dan Scheduler

Queue:

- `payments`
- `tickets`
- `mail`
- `exports`
- `default`

Scheduler:

- Setiap menit: release reservation expired.
- Setiap menit: update status event berdasarkan jadwal.
- Setiap menit: retry webhook receipt yang tertinggal.
- Setiap menit: complete free order dan repair ticket issuance yang tertinggal.
- Setiap 5 menit: rekonsiliasi payment pending lama.
- Harian: hapus export expired.
- Harian: hapus check-in attempt untuk event yang telah berakhir lebih dari 90 hari.
- Harian: monitor failed jobs.

Setiap job menentukan timeout, retry, backoff, dan idempotency behavior.

## 16. Cache

- Redis cache hanya untuk read model.
- Inventori dan payment selalu membaca sumber data transaksional.
- Dashboard dapat di-cache 30 detik.
- Broadcast atau mutation dapat menginvalidasi key terkait setelah commit.

## 17. Keamanan

- Session cookie aman pada production.
- CSRF aktif untuk browser.
- Query organizer dibatasi `organization_id`.
- Webhook memakai signature verification.
- Upload memeriksa MIME dan ukuran.
- File private memakai temporary signed URL.
- Log tidak memuat secret, QR payload, atau data kartu.
- Admin override dan komisi diaudit.
- Online URL serta access instruction event hybrid disimpan terenkripsi dan hanya
  didekripsi oleh action `GetHybridAccess` setelah memverifikasi user sebagai owner,
  order berstatus paid, dan tiket berstatus active.
- Email, PDF tiket, dan QR hanya mengarah ke Ticket Wallet privat; ketiganya tidak
  memuat meeting URL mentah.

## 18. Observability

Log terstruktur memuat request ID dan public ID resource yang relevan. Metric minimum:

- checkout success/failure
- active dan expired reservation
- webhook valid/invalid/duplicate
- ticket issuance duration
- scan valid/duplicate/invalid
- queue depth dan failed job
- export duration
- commission calculation anomaly

## 19. Testing

Snapshot verifikasi 2 Agustus 2026: `php artisan test` menyelesaikan **93 test dan
273 assertion tanpa kegagalan**. Suite memakai SQLite in-memory dan
`MockGatewayAdapter`, sehingga tidak mengirim request ke Midtrans Sandbox. Daftar di
bawah mencampur coverage aktif dan target penguatan berikutnya; concurrency dan
browser test penuh belum boleh dianggap selesai hanya dari snapshot tersebut.

### Unit

- Money dan commission calculation.
- State transition.
- Promo eligibility.
- Provider status mapping.
- QR verification.

### Feature

- Role dan policy.
- Publish event.
- Checkout dan reservation.
- Webhook valid, invalid, duplicate.
- Crash setelah webhook receipt tersimpan tetapi sebelum settlement.
- Settlement setelah expiry menghasilkan full refund tanpa tiket.
- Payment dummy melewati flow yang sama dengan provider.
- Free order mengonversi reservation tanpa payment.
- Attendee tersimpan sebelum session payment dibuat.
- Ticket issuance idempotent.
- Scheduled repair menerbitkan tiket yang tertinggal.
- Check-in valid dan duplicate.
- Scan di luar window menghasilkan `outside_window` tanpa membuat `check_ins`.
- Admin tanpa assignment event staff ditolak saat scan.
- Dua checkout dengan promo terakhir tidak melewati usage limit.
- Commission override dan historical snapshot.
- Full refund merefund semua tiket dan tidak menyisakan state parsial.
- Export scoped ke organisasi.

### Concurrency

- Dua checkout untuk tiket terakhir.
- Dua webhook yang sama.
- Dua scanner untuk tiket yang sama.

### Browser

- Checkout sampai ticket wallet.
- Organizer membuat event.
- Scanner pada viewport mobile.

## 20. Deployment

Topologi scale-out:

```text
Load Balancer
  -> Laravel Web
  -> Reverb

Laravel Web and Workers
  -> PostgreSQL
  -> Redis
  -> Object Storage
```

Untuk demo portfolio, web, queue worker, scheduler, Reverb, PostgreSQL, dan Redis
boleh dijalankan pada satu mesin atau satu compose stack. Diagram di atas adalah arah
scale-out, bukan klaim bahwa demo memakai cluster production.

## 21. Keputusan dan Trade-off

### Modular monolith

Saya memilih satu aplikasi karena inventory dan payment masih diuntungkan oleh
transaction database yang sama. Microservice pada tahap ini akan menambah failure
mode tanpa kebutuhan beban yang terbukti.

### Venue embedded

Satu event hanya memerlukan satu venue pada MVP. Kolom venue menjadi snapshot
historis yang mudah dipahami. Tabel reusable venue baru dibuat jika organizer perlu
memakai venue yang sama berulang kali atau event memiliki banyak lokasi.

### Payout tidak dimodelkan

Organizer net tetap dihitung, tetapi transfer dana ke organizer berada di luar MVP.
Ini disengaja agar sistem tidak seolah memiliki ledger dan rekonsiliasi payout yang
belum benar-benar dibangun.

### Realtime diprioritaskan untuk check-in

Check-in paling membutuhkan latensi rendah dan paling kuat untuk demo. Dashboard
penjualan tetap benar dengan refetch, jadi channel-nya bisa menunggu.

## 22. Open Questions

- Apakah participant fee akan diaktifkan pada MVP?
- Kapan Snap perlu dibatasi eksplisit ke QRIS saja, bukan mengikuti metode aktif di dashboard Midtrans?
- Kapan reusable venue lebih bernilai daripada event snapshot?
- Apakah payout manual perlu ditambahkan setelah laporan organizer net stabil?
