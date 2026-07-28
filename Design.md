# Product and Interface Design

## Metadata

- Versi: 1.2.1
- Diperbarui: 28 Juli 2026
- Catatan revisi: refund request, wallet status mapping, outside-window scan,
  hybrid wallet, dan order cancellation

## 1. Arah

Area peserta ringan dan berorientasi pada penemuan event. Area organizer serta admin
lebih padat, tenang, dan mudah dipindai untuk pekerjaan rutin. Halaman operasional
memakai tabel, filter, status, dan hierarki yang konsisten, bukan kumpulan card
dekoratif.

## 2. Prinsip

1. Status payment, ticket, dan check-in selalu terlihat.
2. Aksi utama berada dekat dengan objek yang dikerjakan.
3. Angka uang, kuota, dan waktu memiliki format konsisten.
4. Error menjelaskan langkah pemulihan.
5. Ticket wallet dan scanner dirancang mobile-first.
6. State kritis menunggu konfirmasi server.

## 3. Visual System

| Token | Nilai | Penggunaan |
|---|---|---|
| `brand-600` | `#D9485F` | Accent nonteks dan elemen dekoratif |
| `brand-700` | `#B8324A` | Aksi utama dengan teks putih, kontras 5,84:1 |
| `teal-600` | `#0F766E` | Check-in valid |
| `ink-950` | `#171717` | Teks utama |
| `ink-700` | `#404040` | Teks sekunder |
| `canvas` | `#F7F7F5` | Latar |
| `surface` | `#FFFFFF` | Permukaan |
| `border` | `#DADAD7` | Divider |
| `warning` | `#B45309` | Peringatan |
| `danger` | `#B42318` | Error |

- Radius maksimal 8 px.
- Font UI: Inter atau system sans-serif.
- Angka dashboard memakai tabular numerals.
- Letter spacing 0.
- Ikon memakai Lucide.
- Icon button berukuran stabil dan memiliki tooltip jika diperlukan.
- Status selalu memiliki label, bukan warna saja.

## 4. Navigasi

### Peserta

```text
Event
  -> Search dan Filter
  -> Detail
  -> Pilih Tiket
  -> Checkout
  -> Payment Status

Akun
  -> Tiket Saya
  -> Pesanan
  -> Profil
```

### Organizer

```text
Dashboard
Event
  -> Semua Event
  -> Buat Event
  -> Detail Event
       -> Ringkasan
       -> Tiket
       -> Pesanan
       -> Peserta
       -> Check-in
       -> Laporan
Tim
Pengaturan Organisasi
```

### Admin

```text
Overview
Verifikasi Organizer
Moderasi Event
Kategori Event
Transaksi
Refund
Pengguna
Pengaturan Platform
Audit Log
System Health
```

`Pengaturan Platform` memuat komisi default dan participant fee. Override komisi
organisasi berada pada detail organisasi agar konteksnya jelas.

## 5. Pengalaman Peserta

### Daftar Event

- Search.
- Filter kategori, kota, tanggal, format, dan harga.
- Sort tanggal, terbaru, atau populer.
- Grid banner dengan aspect ratio stabil.
- Pagination dengan filter di URL.

### Detail Event

Menampilkan banner, judul, tanggal, venue, organizer, harga mulai, deskripsi, syarat,
dan refund policy. Pada mobile, aksi pilih tiket berada pada bottom action bar.
Online URL dan access instruction event hybrid tidak tampil pada halaman publik.

### Pilih Tiket

- Ticket type, harga, benefit, waktu penjualan, dan availability.
- Quantity stepper dengan batas stabil.
- Unavailable state menjelaskan belum dijual, habis, atau sudah tutup.
- Total tidak menggeser layout.

### Checkout

- Data pemesan.
- Data setiap pemegang tiket, satu form per unit.
- Promo setelah fitur Should diaktifkan; field tidak tampil pada core MVP awal.
- Participant fee jika aktif.
- Ringkasan harga.
- Reservation expiry.
- Persetujuan syarat.

Komisi platform tidak ditampilkan sebagai biaya tambahan peserta karena dipotong
dari pendapatan organizer. Tombol menuju payment baru aktif setelah data semua
pemegang tiket valid dan tersimpan. Untuk order gratis, label aksi menjadi
`Selesaikan pesanan gratis` dan tidak membuka provider payment.

### Payment Status

- Pending: instruksi, tombol cek status, dan tombol batalkan pesanan milik sendiri.
- Paid: tombol lihat tiket.
- Failed: opsi membuat attempt baru.
- Expired: kuota telah dilepas.
- Late payment: dana diterima terlambat, tiket tidak diterbitkan, dan full refund
  sedang diproses.
- Refunded: status dan tiket yang dibatalkan.

Konfirmasi pembatalan order pending tidak meminta input alasan. Order tersebut tetap
terlihat pada riwayat Pesanan dengan status cancelled, tetapi tidak masuk Ticket
Wallet karena tiket belum pernah diterbitkan.

Adapter dummy pada demo memberi aksi `Selesaikan pembayaran demo` dengan label yang
jelas bahwa itu bukan provider production.

### Ticket Wallet

- Filter upcoming, past, dan inactive.
- Satu card per tiket.
- QR, ticket code, event, pemegang, waktu, venue, dan status.
- Online URL serta access instruction untuk event hybrid dari order paid.
- File PDF tersedia setelah job selesai.

Online access hanya dimuat dari halaman wallet setelah server memverifikasi owner,
order paid, dan tiket active. Email, PDF, dan QR mengarah ke wallet dan tidak pernah
menampilkan meeting URL mentah.

Filter inactive memetakan tiket berstatus refunded atau void. Order cancelled tidak
memiliki tiket dan hanya tampil pada riwayat Pesanan, sehingga tidak menjadi filter
atau item pada Ticket Wallet.

## 6. Organizer

### Dashboard

- Filter event dan rentang waktu.
- KPI: gross sales, platform commission, organizer net, tiket terjual, check-in.
- Grafik penjualan.
- Breakdown ticket type.
- Recent order table.
- Alert event segera dimulai.

KPI adalah baris metrik ringkas. Formula memiliki tooltip definisi agar organizer
tidak menebak perbedaan gross dan net.

### Event List

Tabel memuat nama, jadwal, status, penjualan terhadap kuota, gross sales, dan menu
aksi. Mobile memakai list terstruktur.

### Event Editor

1. Informasi dasar.
2. Jadwal dan venue.
3. Ticket type.
4. Media dan deskripsi.
5. Kebijakan.
6. Review.

Review menampilkan publish checklist dari [Rules.md](./Rules.md).

### Event Operations

Tab:

- Ringkasan.
- Tiket.
- Pesanan.
- Peserta.
- Check-in.
- Laporan.

Setiap tab memiliki URL sendiri. Filter table disimpan di query string.

Pada tab Pesanan, anggota dengan effective capability `refund.request` dapat membuka
order paid dan memilih `Ajukan full refund`. Secara default capability ini tersedia
untuk member role owner, admin, dan finance. Dialog meminta reason, menampilkan
seluruh tiket dan total refund, lalu membuat request berstatus requested. Tombol
disembunyikan tanpa capability dan server tetap menolak request yang tidak
terotorisasi. Organizer dapat melihat status review dan tidak dapat memanggil
provider refund secara langsung.

### Check-in Monitor

- Counter hadir dibanding tiket aktif.
- Feed check-in terbaru.
- Breakdown ticket type.
- Connection status.
- Tombol scanner.
- Refetch otomatis setelah reconnect.

## 7. Scanner

```text
+--------------------------------+
| Back  Nama Event        Online |
|--------------------------------|
|                                |
|       Camera scan area         |
|       fixed aspect ratio       |
|                                |
|--------------------------------|
| [Flash] [Camera] [Input Code]  |
|--------------------------------|
| Hasil scan terakhir            |
+--------------------------------+
```

Hasil:

- Valid: teal, nama, ticket type, waktu.
- Duplicate: warning dan waktu check-in pertama.
- Wrong event: danger tanpa membuka data pribadi.
- Void/refunded: danger dan status.
- Outside window: kuning dengan pesan `Check-in belum dibuka` atau
  `Check-in sudah ditutup`, menampilkan jam buka/tutup check-in, serta tombol
  `Scan berikutnya`.
- Network error: tidak pernah ditampilkan sebagai valid.

Scanner memberi cooldown singkat, tetapi server tetap menangani race condition.
Hasil outside window tidak menaikkan counter dan tidak membuat check-in valid; hanya
attempt yang dicatat.
Halaman scanner hanya dapat dibuka melalui assignment event staff aktif. Admin yang
belum ditugaskan melihat permission-denied state dan tautan ke pengelolaan staff,
bukan tombol override scan.

## 8. Admin

### Platform Settings

- Default commission input dalam persen, disimpan sebagai basis points.
- Toggle participant fee.
- Participant fee rate jika aktif.
- Preview formula dan contoh nominal.
- Save membutuhkan confirmation dan reason.
- Riwayat perubahan mengarah ke audit log.

### Organization Detail

- Verification status.
- Member summary.
- Event summary.
- Commission mode: gunakan default atau override.
- Nilai efektif dan tanggal perubahan terakhir.
- Reset override ke default.

### Category Management

Table sederhana: nama, slug, status aktif, jumlah event, dan aksi edit. Category yang
sudah dipakai tidak dihapus permanen, hanya dinonaktifkan.

### Moderation dan Transactions

Admin memakai preview event yang sama dengan peserta. Pencarian transaksi menerima
order number, public ID, email, atau provider reference. Detail transaksi menampilkan
timeline order dan payment serta tautan menuju halaman Refund ketika order memenuhi
syarat full refund.

### Refund Management

Menu Refund membuka halaman terpisah `/admin/refunds`, bukan sub-view Transaksi.
Halaman memiliki tab `Request Organizer` dan `Semua Refund`, pencarian berdasarkan
order number, public ID, email, atau provider reference, serta filter source dan
status.

Antrean `Request Organizer` hanya memuat refund `source = organizer` berstatus
requested. Detail request menampilkan organizer, order, reason, tiket, riwayat
check-in, total, serta dampak ke payment, commission reversal, dan organizer net.
Aksi approve mencatat `approved_by` dan meneruskan full refund ke processing; reject
wajib mencatat alasan keputusan.

Admin juga dapat menginisiasi full refund langsung dari order paid yang eligible.
Flow ini wajib meminta reason dan confirmation, membuat refund
`source = platform_admin` mulai dari approved, lalu langsung menjalankan processing
tanpa masuk antrean review.

MVP hanya menyediakan full refund. Dialog konfirmasi menampilkan seluruh tiket yang
akan dibatalkan dan total penuh yang dikembalikan; tidak ada input nominal atau
pemilihan tiket.

## 9. Component Inventory

- App shell dan role switcher.
- Breadcrumb.
- Server-side data table.
- Filter bar.
- Status badge.
- Money dan timezone display.
- Event banner uploader.
- Ticket quantity stepper.
- Reservation countdown.
- Payment status panel.
- Attendee form list.
- QR ticket.
- Scanner viewport.
- KPI row dan sales chart.
- Commission input dan formula preview.
- Confirmation dialog.
- Empty, loading, error, dan permission-denied state.

Tidak ada notification bell karena in-app notification center bukan MVP.

## 10. State dan Feedback

Setiap layar data memiliki loading, empty, error, unauthorized, disabled, dan success
state. Optimistic UI tidak dipakai untuk:

- inventori
- payment
- refund
- komisi
- check-in

Toast hanya untuk hasil nonkritis. Hasil transaksi tetap terlihat sebagai state
halaman.

## 11. Responsiveness

- Tabel menjadi list terstruktur pada layar sempit.
- Filter sekunder pindah ke drawer.
- QR, scanner, counter, dan toolbar memiliki dimensi stabil.
- Teks panjang wrap tanpa menutup tombol.
- Tidak ada font yang diskalakan langsung berdasarkan viewport.

Viewport verifikasi minimum:

- 360 x 800
- 390 x 844
- 768 x 1024
- 1440 x 900

## 12. Aksesibilitas

- Semantic HTML.
- Label input tetap terlihat.
- Keyboard support dan focus state.
- Focus trap pada dialog.
- Error terhubung ke input.
- Grafik memiliki ringkasan tekstual atau table.
- Kontras WCAG AA.
- Reduced motion dihormati.
- Scanner menyediakan input kode manual.

## 13. Format Konten

- Uang: `Rp150.000`.
- Tanggal: `12 Agustus 2026`.
- Waktu: `19.30 WIB`.
- Order: `ORD-20260812-ABC123`.
- Ticket: `TKT-ABC1-23XY`.
- UI status Bahasa Indonesia, enum backend Bahasa Inggris.

## 14. Validasi Desain

- Uji checkout mobile dan desktop.
- Uji scanner valid, duplicate, outside window, dan jaringan lambat.
- Uji keyboard untuk checkout dan admin settings.
- Uji judul, nama, venue, dan nominal panjang.
- Bandingkan formula di checkout, order detail, dashboard, dan export.
- Pastikan perubahan komisi menampilkan nilai efektif tanpa mengubah order lama.
