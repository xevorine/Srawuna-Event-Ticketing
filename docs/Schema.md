# Skema Database

## Metadata

- Versi: 1.3.0
- Diperbarui: 2 Agustus 2026
- Database target: PostgreSQL
- Catatan revisi: tabel payment_attempts (actual implementation), tambahan kolom
  provider_order_id, penyesuaian nama tabel dari payments ke payment_attempts

Skema ini mengimplementasikan invariant pada [Rules.md](./Rules.md).

## 1. Konvensi

- Primary key internal: `bigint`.
- Public ID: `uuid`, unique, dibuat oleh aplikasi.
- Waktu: `timestamptz`.
- Uang: `bigint`.
- Rate: integer basis points.
- Mata uang: `char(3)`.
- Semua foreign key penting di-index.
- Data finansial dan audit tidak dihapus permanen.

## 2. ERD Inti

```mermaid
erDiagram
    PLATFORM_SETTINGS ||--o{ ORGANIZATIONS : defaults
    USERS ||--o{ USER_ROLES : has
    ROLES ||--o{ USER_ROLES : assigns
    USERS ||--o{ ORGANIZATION_MEMBERS : joins
    ORGANIZATIONS ||--o{ ORGANIZATION_MEMBERS : contains
    ORGANIZATIONS ||--o{ EVENTS : owns
    EVENTS ||--o{ TICKET_TYPES : offers
    EVENTS ||--o{ EVENT_STAFF : assigns
    USERS ||--o{ EVENT_STAFF : works

    USERS ||--o{ ORDERS : places
    EVENTS ||--o{ ORDERS : receives
    ORDERS ||--|{ ORDER_ITEMS : contains
    TICKET_TYPES ||--o{ ORDER_ITEMS : selected
    ORDER_ITEMS ||--|{ ORDER_ITEM_ATTENDEES : identifies
    ORDER_ITEMS ||--|| TICKET_RESERVATIONS : reserves
    ORDERS ||--o{ PAYMENTS : attempts
    PAYMENTS ||--o{ REFUNDS : returns

    ORDER_ITEM_ATTENDEES ||--o| TICKETS : becomes
    ORDER_ITEMS ||--o{ TICKETS : issues
    USERS ||--o{ TICKETS : owns
    TICKETS ||--o| CHECK_INS : admits
    EVENT_STAFF ||--o{ CHECK_INS : records
    EVENTS ||--o{ CHECK_IN_ATTEMPTS : receives
    EVENT_STAFF ||--o{ CHECK_IN_ATTEMPTS : performs
    TICKETS o|--o{ CHECK_IN_ATTEMPTS : referenced_by

    EVENTS ||--o{ PROMOTIONS : has
    PROMOTIONS ||--o{ PROMOTION_REDEMPTIONS : redeemed
    USERS ||--o{ REPORT_EXPORTS : requests
    USERS ||--o{ AUDIT_LOGS : acts
```

## 3. Identity

### `users`

`id`, `public_id`, `name`, `email`, `phone`, `password`, `email_verified_at`,
`status`, `locale`, `last_login_at`, timestamps, dan `deleted_at`.

Constraint:

- `public_id` unique.
- Email memakai perbandingan case-insensitive dan unique.
- Status: active, suspended, anonymized.

### `roles`

Seed: admin, organizer, participant.

### `user_roles`

`user_id`, `role_id`, `created_at`. Primary key `(user_id, role_id)`.

## 4. Platform dan Organisasi

### `platform_settings`

Satu row aktif untuk konfigurasi yang dapat diubah admin.

| Kolom | Tipe | Aturan |
|---|---|---|
| id | smallint | PK, bernilai 1 |
| default_commission_rate_bps | integer | 0 sampai 10000 |
| participant_fee_enabled | boolean | default false |
| participant_fee_rate_bps | integer | 0 sampai 10000 |
| updated_by | bigint | FK users, nullable untuk initial seed/system |
| created_at, updated_at | timestamptz | required |

Perubahan row ini selalu dicatat pada audit log.

### `organizations`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| name | varchar(160) | required |
| slug | varchar(180) | unique |
| legal_name | varchar(200) | nullable |
| email | citext | required |
| phone | varchar(30) | nullable |
| status | varchar(30) | pending, approved, rejected, suspended |
| commission_rate_bps | integer | nullable override, 0 sampai 10000 |
| verification_notes | text | nullable |
| verified_by | bigint | FK users, nullable |
| verified_at | timestamptz | nullable |
| created_at, updated_at | timestamptz | required |

Rate efektif:

```text
coalesce(organizations.commission_rate_bps,
         platform_settings.default_commission_rate_bps)
```

### `organization_members`

`organization_id`, `user_id`, `member_role`, `permissions` JSONB default `{}`,
`status`, `joined_at`, dan timestamps.

Unique `(organization_id, user_id)`.

Member role: owner, admin, event_manager, finance, checkin_manager, viewer.

`permissions` adalah object berisi boolean override capability granular. Effective
permission dihitung dari baseline `member_role` yang digabung dengan override ini;
policy tidak membandingkan nama role secara langsung. Baseline `refund.request`
bernilai true untuk owner, admin, dan finance serta false untuk role lain. Owner
selalu memiliki seluruh capability dan nilai false pada override diabaikan.

## 5. Event

### `categories`

`id`, `public_id`, `name`, `slug`, `is_active`, timestamps.

### `events`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| organization_id | bigint | FK organizations |
| category_id | bigint | FK categories |
| title | varchar(200) | required |
| slug | varchar(230) | unique |
| summary | varchar(500) | required untuk publish |
| description | text | required untuk publish |
| format | varchar(20) | offline, hybrid |
| status | varchar(30) | lihat Rules.md |
| timezone | varchar(64) | IANA timezone |
| starts_at, ends_at | timestamptz | required |
| venue_name | varchar(200) | required |
| venue_address | text | required |
| city | varchar(100) | required |
| latitude, longitude | numeric | nullable |
| online_access_url | text | nullable, encrypted oleh aplikasi |
| online_access_instructions | text | nullable, encrypted oleh aplikasi |
| banner_path | text | nullable |
| terms, refund_policy | text | required untuk publish |
| checkin_opens_at, checkin_closes_at | timestamptz | nullable |
| submitted_at, published_at, cancelled_at | timestamptz | nullable |
| cancellation_reason | text | nullable |
| created_by, updated_by | bigint | FK users, nullable |
| created_at, updated_at | timestamptz | required |
| deleted_at | timestamptz | hanya draft tanpa transaksi |

Venue sengaja berupa snapshot pada event. Tidak ada tabel `venues` sampai kebutuhan
reuse atau multi-venue muncul.

Untuk `format = hybrid`, `online_access_url` dan `online_access_instructions` wajib
terisi sebelum publish. Nilainya tidak masuk endpoint publik. Application action
hanya mendekripsi setelah memverifikasi user sebagai owner tiket, order berstatus
paid, dan tiket berstatus active. Email, PDF, dan QR hanya menyimpan URL menuju
Ticket Wallet, bukan meeting URL mentah.

Index: `(organization_id, status, starts_at)`, `(status, starts_at)`, dan
`(category_id, status)`.

### `event_reviews`

`event_id`, nullable `reviewer_id`, `decision`, `notes`, `snapshot`, `created_at`.

## 6. Ticket Type

### `ticket_types`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| event_id | bigint | FK events |
| name | varchar(120) | required |
| description | text | nullable |
| price | bigint | >= 0 |
| currency | char(3) | IDR |
| capacity | integer | > 0 |
| reserved_quantity | integer | >= 0 |
| sold_quantity | integer | >= 0 |
| min_per_order | integer | >= 1 |
| max_per_order | integer | >= min |
| sales_start_at, sales_end_at | timestamptz | required |
| is_active | boolean | default true |
| sort_order | integer | default 0 |
| created_at, updated_at | timestamptz | required |

Constraint:

```text
reserved_quantity + sold_quantity <= capacity
sales_end_at > sales_start_at
```

## 7. Order dan Reservation

### `orders`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| order_number | varchar(32) | unique |
| user_id | bigint | FK users |
| event_id | bigint | FK events |
| status | varchar(30) | pending_payment, paid, expired, cancelled, refunded |
| currency | char(3) | IDR |
| subtotal | bigint | >= 0 |
| discount_total | bigint | >= 0 |
| participant_fee_rate_bps | integer | snapshot, 0 sampai 10000 |
| participant_fee_total | bigint | >= 0 |
| commission_rate_bps | integer | snapshot, 0 sampai 10000 |
| platform_commission_total | bigint | snapshot, >= 0 |
| grand_total | bigint | >= 0 |
| ticket_refund_total | bigint | >= 0 |
| participant_fee_refund_total | bigint | >= 0 |
| commission_reversal_total | bigint | >= 0 |
| buyer_name, buyer_email, buyer_phone | varchar/citext | snapshot |
| expires_at, paid_at, expired_at, cancelled_at | timestamptz | nullable |
| metadata | jsonb | default `{}` |
| created_at, updated_at | timestamptz | required |

Index: `(user_id, created_at desc)`, `(event_id, status, paid_at)`, dan partial
index order pending pada `expires_at`.

Semantik status:

- `expired` diisi otomatis untuk order pending yang melewati `expires_at`.
- `cancelled` hanya untuk pembatalan mandiri oleh participant selama pending.
- Organizer tidak dapat mengubah order menjadi cancelled.
- Order paid berakhir melalui full refund; pembatalan event adalah flow terpisah.
- Tidak ada `cancellation_reason` pada orders di MVP. Actor selalu `orders.user_id`
  dan penyebab status cancelled selalu pembatalan mandiri participant; `cancelled_at`
  sudah cukup untuk kebutuhan operasional.

Check:

```text
discount_total <= subtotal
grand_total = subtotal - discount_total + participant_fee_total
```

Ketika participant fee nonaktif saat order dibuat,
`participant_fee_rate_bps = participant_fee_total = 0`.

### `order_items`

`order_id`, `ticket_type_id`, `ticket_name`, `unit_price`, `quantity`, `subtotal`,
`discount_total`, `total`, dan timestamps.

Unique `(order_id, ticket_type_id)`.

### `order_item_attendees`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| order_item_id | bigint | FK order_items |
| unit_sequence | integer | 1 sampai quantity order item |
| attendee_name | varchar(150) | required |
| attendee_email | citext | nullable |
| attendee_phone | varchar(30) | nullable |
| created_at, updated_at | timestamptz | required |

Unique `(order_item_id, unit_sequence)`. Application invariant memastikan jumlah
attendee sama dengan `order_items.quantity` sebelum payment session dibuat atau
`CompleteFreeOrder` dijalankan. Data attendee tidak dapat diubah setelah salah satu
dari dua langkah tersebut dimulai.

### `ticket_reservations`

`order_item_id`, `ticket_type_id`, `quantity`, `status`, `expires_at`,
`converted_at`, `released_at`, `release_reason`, dan timestamps.

Status: active, converted, released. Unique `order_item_id`. Partial index pada
`expires_at` untuk reservation active.

## 8. Promo

### `promotions`

`id`, `public_id`, `event_id`, `code_normalized`, `name`, `type`, `value`,
`max_discount`, `starts_at`, `ends_at`, `usage_limit`, `usage_limit_per_user`,
`reserved_count`, `redeemed_count`, `minimum_order_amount`, `is_active`, timestamps.

### `promotion_ticket_types`

Primary key `(promotion_id, ticket_type_id)`.

### `promotion_redemptions`

`promotion_id`, `order_id`, `user_id`, `amount`, `status`, `reserved_at`,
`redeemed_at`, `released_at`, timestamps.

Status: reserved, redeemed, released. Unique `order_id` menjamin maksimal satu promo
per order. Pembuatan order menambah `reserved_count`; payment atau free completion
memindahkannya ke `redeemed_count`; expiry/cancel melepaskan reserved count.

## 9. Payment

### `payment_attempts`

> Nama tabel aktual dalam implementasi adalah `payment_attempts` (bukan `payments`).

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| order_id | bigint | FK orders |
| provider_order_id | varchar | nullable, unique — ID transaksi dari payment gateway (non-UUID safe) |
| gateway | varchar(150) | nama class adapter, e.g. `MidtransGatewayAdapter` |
| transaction_id | varchar(150) | nullable — ID internal atau alias |
| attempt_number | integer | > 0 |
| provider | varchar(30) | midtrans, mock, free, atau adapter lain |
| provider_reference | varchar(150) | nullable |
| status | varchar(30) | pending, success, failed, expired |
| amount | bigint | >= 0 |
| currency | char(3) | IDR |
| payment_method | varchar(50) | nullable |
| payload | jsonb | snap_token, redirect_url, dan data provider — tidak dipindahkan ke tabel terpisah pada MVP |
| expires_at, paid_at, failed_at | timestamptz | nullable |
| created_at, updated_at | timestamptz | required |

Unique `(order_id, attempt_number)`. `provider_order_id` unique untuk mencegah duplikasi
notifikasi webhook. Kolom ini bertipe `string` (bukan `uuid`) karena Midtrans dapat mengirimkan
ID non-UUID, terutama pada payload *notification test* dari dashboard.

**Kenapa `provider_order_id` terpisah dari `transaction_id`?** Midtrans mengirim `order_id`
sebagai identifier pada webhook payload. Nilai ini bisa berupa UUID (order normal) atau string
arbitrer (tes notifikasi). Kolom `provider_order_id` menyimpan nilai apa adanya dari gateway
sehingga webhook handler dapat mencari attempt tanpa memaksa cast ke tipe UUID PostgreSQL.

### `payment_webhook_events`

`id`, `provider`, `provider_event_id`, `event_type`, `signature_valid`,
`payload_hash`, `sanitized_payload`, nullable `payment_id`, `status`,
`attempt_count`, `failure_reason`, `received_at`, `processing_started_at`,
`processed_at`, timestamps.

Unique `(provider, provider_event_id)`.

Status: received, processing, processed, failed_retryable, failed_terminal. Setelah
signature valid, insert receipt berstatus received adalah write pertama dan
di-commit dalam transaction singkat. Transaction settlement terpisah kemudian
mengunci row receipt tersebut. Receipt yang tertinggal pada received,
failed_retryable, atau processing melewati timeout aman untuk dijalankan kembali.

### `refunds`

`id`, `public_id`, `payment_id`, `order_id`, `source`, nullable `requested_by`,
nullable `approved_by`, `provider_reference`, `idempotency_key`, `amount`, `ticket_amount`,
`participant_fee_amount`, `commission_reversal_amount`, `status`, `reason`,
`requested_at`, `processed_at`, timestamps.

`source` hanya bernilai organizer, platform_admin, atau system. Nilai tersebut
merekam inisiator refund, bukan aktor approval atau processing, dan immutable selama
lifecycle row. Karena itu request organizer tetap memakai `source = organizer`
setelah disetujui admin; admin penyetuju disimpan pada `approved_by`. Source system
memakai `requested_by = null`; pemicu seperti `late_payment_after_expiry` dan
`duplicate_payment` disimpan pada `reason`. Unique `payment_id`. MVP memakai satu row
refund per payment; retry mengubah row yang sama memakai `idempotency_key`, bukan
membuat partial refund baru.

Status enum: requested, approved, rejected, processing, succeeded, failed.

- Source organizer mulai dari requested dan membutuhkan review admin.
- Source platform_admin dapat mulai dari approved.
- Source system mulai dari approved atau processing sesuai adapter.

Database check:

```text
amount = ticket_amount + participant_fee_amount
```

Application invariant di dalam transaction:

```text
amount = orders.grand_total
ticket_amount = orders.subtotal - orders.discount_total
participant_fee_amount = orders.participant_fee_total
commission_reversal_amount <= platform commission yang belum direversal
```

Untuk full refund, `commission_reversal_amount =
orders.platform_commission_total`. Tidak ada tabel `refund_items` pada MVP karena
seluruh tiket dalam order selalu direfund bersama.

## 10. Tiket

### `tickets`

| Kolom | Tipe | Aturan |
|---|---|---|
| id | bigint | PK |
| public_id | uuid | unique |
| ticket_code | varchar(32) | unique |
| order_item_id | bigint | FK order_items |
| order_item_attendee_id | bigint | FK order_item_attendees, unique |
| ticket_type_id | bigint | FK ticket_types |
| owner_user_id | bigint | FK users |
| unit_sequence | integer | > 0 |
| attendee_name | varchar(150) | required |
| attendee_email | citext | nullable |
| status | varchar(20) | active, checked_in, void, refunded |
| qr_secret_hash | varchar(255) | required |
| qr_version | integer | default 1 |
| issued_at, voided_at | timestamptz | nullable sesuai status |
| void_reason | text | nullable |
| pdf_path | text | nullable |
| created_at, updated_at | timestamptz | required |

Unique `(order_item_id, unit_sequence)`.

## 11. Event Staff dan Check-in

### `event_staff`

`event_id`, `user_id`, nullable `assigned_by`, `permissions` JSONB, `starts_at`, `ends_at`,
`revoked_at`, timestamps. Unique `(event_id, user_id)`.

### `check_ins`

`id`, `public_id`, `event_id`, `ticket_id`, `event_staff_id` required, `checked_in_at`,
`gate`, `device_id_hash`, `request_id`, `created_at`.

Unique `ticket_id` dan unique `request_id`.

### `check_in_attempts`

`id`, `public_id`, `event_id`, nullable `ticket_id`, `event_staff_id` required, `result`,
`ticket_code_masked`, `device_id_hash`, `request_id`, `attempted_at`.

Result: valid, duplicate, wrong_event, not_found, void, refunded, not_authorized,
outside_window. `ticket_id` tetap nullable karena beberapa hasil tidak dapat
di-resolve ke tiket.

Index: `(event_id, attempted_at)`, `(event_staff_id, attempted_at)`, dan
`(ticket_id, attempted_at)` ketika ticket tersedia. Scheduled job harian menghapus
attempt jika `events.ends_at < now() - interval '90 days'`. Job tidak menyentuh
`check_ins`.

## 12. Export dan Audit

### `report_exports`

`id`, `public_id`, `organization_id`, nullable `event_id`, nullable `requested_by`,
`report_type`, `format`, `filters` JSONB, `status`, `file_path`, `row_count`,
`failure_reason`, `started_at`, `completed_at`, `expires_at`, timestamps.

### `audit_logs`

`id`, `public_id`, nullable `actor_user_id`, nullable `organization_id`, `action`,
`subject_type`, `subject_id`, nullable `before` JSONB, nullable `after` JSONB,
nullable `reason`, `request_id`, `ip_hash`, `user_agent`, `created_at`.

Index berdasarkan subject, actor, organization, action, dan waktu.

Tidak ada tabel `notifications` karena notification center tidak termasuk MVP.
Email delivery memakai queue dan provider log eksternal; failure penting tetap
terlihat pada failed jobs dan application logs.

## 13. Constraint Kritis

1. `reserved_quantity + sold_quantity <= capacity`.
2. Provider event webhook unik.
3. `(order_item_id, unit_sequence)` tiket unik.
4. `check_ins.ticket_id` unik.
5. `check_ins.request_id` unik.
6. Rate antara 0 dan 10000 basis points.
7. Semua money dan quantity tidak negatif.
8. Waktu selesai setelah waktu mulai.
9. `promotion_redemptions.order_id` unik.
10. `(order_item_id, unit_sequence)` attendee unik.
11. `tickets.order_item_attendee_id` unik.
12. Full refund unik per payment.
13. Payment session `expires_at <= orders.expires_at`.
14. Event hybrid memiliki online access URL dan instruction sebelum publish.

## 14. Aturan `ON DELETE` Foreign Key

Default semua foreign key adalah `ON DELETE RESTRICT`. Data finansial,
fulfillment, inventori, check-in, dan audit tidak boleh hilang karena parent
dihapus. User dengan riwayat bisnis dianonimkan, bukan dihapus.

Pengecualian eksplisit:

| Aksi | Foreign key |
|---|---|
| `CASCADE` | `user_roles.user_id`, `user_roles.role_id`, `promotion_ticket_types.promotion_id`, `promotion_ticket_types.ticket_type_id` |
| `SET NULL` | `platform_settings.updated_by`, `organizations.verified_by`, `events.created_by`, `events.updated_by`, `event_reviews.reviewer_id`, `event_staff.assigned_by`, `refunds.requested_by`, `refunds.approved_by`, `report_exports.requested_by`, `audit_logs.actor_user_id`, `audit_logs.organization_id`, `payment_webhook_events.payment_id`, `check_in_attempts.ticket_id` |
| `RESTRICT` | Seluruh FK lain, termasuk organization-event, event-ticket type, event-order, order-item, order-payment, order-refund, item-attendee, item-reservation, attendee-ticket, payment-refund, ticket-check-in, dan event-event staff |

Kolom pada kelompok `SET NULL` wajib nullable. Event, organization, ticket type,
promotion, order, payment, refund, ticket, reservation, redemption, event staff,
dan check-in yang sudah memiliki relasi tidak di-hard-delete. Record draft yang
memang boleh dihapus hanya dapat dihapus jika tidak memiliki child yang dibatasi
`RESTRICT`.

## 15. Transaction Boundary

### Create Order

Baca rate efektif, lalu lock ticket type dalam urutan ID dan promotion jika dipakai.
Hitung fee/komisi sekali pada order, simpan item serta attendee per unit, tambah
reservation dan promo reserved counter, lalu commit. Platform settings tidak
di-lock agar checkout tidak terserialisasi secara global.

Payment session baru boleh dibuat setelah commit, setelah jumlah attendee tervalidasi,
dan expiry session dibatasi oleh `orders.expires_at`.

### Release Reservation

Lock reservation, ticket type, dan promotion redemption. Jika masih active, kurangi
reserved quantity dan promo reserved count, lalu ubah keduanya menjadi released.
Action yang sama dipakai secara idempotent oleh expiry otomatis dan pembatalan
participant. Expiry mengisi `expired_at`; pembatalan participant mengisi
`cancelled_at`. Organizer tidak memiliki mutation untuk cancel order.

### Complete Free Order

Lock order, reservation, ticket type, dan promotion redemption. Pastikan
`grand_total = 0`, order belum expired, dan attendee lengkap. Pindahkan inventory
dari reserved ke sold serta promo dari reserved ke redeemed, set order paid dan
`paid_at`, lalu commit. Dispatch ticket issuance setelah commit.

### Receive Webhook

Verifikasi signature, insert `payment_webhook_events` dengan status received memakai
unique `(provider, provider_event_id)`, lalu commit. Jangan mengubah payment, order,
reservation, atau counter dalam transaction receipt ini.

### Payment Paid

Lock receipt yang sudah tersimpan, payment, order, reservation, ticket type,
promotion redemption, dan promotion. Pindahkan reserved ke sold, promo reserved ke
redeemed, ubah status dan tandai receipt processed, commit, lalu dispatch ticket
issuance.

Jika order sudah expired atau reservation released, catat payment serta order
`paid_at` tanpa memindahkan counter, tandai receipt processed, commit, lalu dispatch
full refund dengan `source = system` dan `reason = late_payment_after_expiry`.
Tidak ada ticket issuance. Setelah refund sukses, payment dan order menjadi
refunded.

### Check-in

Lock ticket, validasi assignment dan event, insert check-in unique, ubah ticket
menjadi checked_in, commit, lalu broadcast.

### Refund

Lock refund, payment, order, dan seluruh tiket order. Validasi full amount, simpan
reversal penuh, set `ticket_refund_total`, `participant_fee_refund_total`, dan
`commission_reversal_total` dari komponen refund, ubah semua tiket menjadi refunded,
set payment/order refunded, dan commit.

Untuk reason `late_payment_after_expiry`, tidak ada tiket tetapi order expired
berubah menjadi refunded. Untuk reason `duplicate_payment`, hanya payment attempt
duplikat yang menjadi refunded; order, tiket, dan aggregate refund order utama tidak
berubah. Keduanya memakai `source = system`.

### Repair Jobs

Setiap menit:

- proses ulang webhook receipt valid yang tertinggal;
- jalankan `CompleteFreeOrder` untuk free order yang tertinggal; dan
- untuk order berstatus paid saja, hitung expected ticket dari quantity order item,
  lalu jalankan `IssueTickets` idempotent jika actual ticket kurang.

## 16. Data Turunan

Tidak disimpan kecuali sebagai read model yang dapat dibangun ulang:

- available quantity
- sold-out status
- attendance rate
- gross sales
- organizer net
- platform revenue

Gross historical, discount, dan participant fee memakai
`orders.paid_at IS NOT NULL`, bukan `orders.status = 'paid'`. Nilai `paid_at` tidak
dikosongkan setelah full refund sehingga refund mengimbangi gross melalui kolom
refund total.

## 17. Urutan Migration

1. Users, roles, user roles.
2. Platform settings, organizations, members.
3. Categories, events, reviews.
4. Ticket types.
5. Orders, items, item attendees, dan reservations.
6. Payments, webhook events, dan refunds.
7. Tickets.
8. Event staff, check-ins, dan attempts.
9. Exports dan audit logs.
10. Promotions serta redemptions setelah core MVP stabil.
11. Check constraint dan index tambahan.

Seluruh tabel promo tetap didokumentasikan sebagai target-state. Migration promo
tidak dibuat pada milestone awal dan tidak menjadi dependency scaffold, auth,
organisasi, event, atau core commerce.

## 18. Seed Pengembangan

- Tiga role global.
- Platform settings dengan komisi 500 bps.
- Admin dan organisasi approved dengan override null.
- Event draft, published, dan completed.
- Ticket type gratis, regular, dan VIP.
- Order pending, paid, expired, dan refunded.
- Payment dummy untuk alur demo.
- Tiket active dan checked_in.
