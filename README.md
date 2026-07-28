# Srawuna

Srawuna adalah blueprint sistem manajemen event dan ticketing berbasis Laravel.
Alur utamanya mencakup pembuatan event, reservation kuota, pembayaran, penerbitan
tiket QR, check-in realtime, dashboard penjualan, dan export laporan.

> Status saat ini: design blueprint. Laravel application belum di-scaffold.
> Versi blueprint: 1.2.1.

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

## Stack Rencana

- Laravel dan PHP 8.3+
- PostgreSQL
- Redis
- Inertia.js, Vue 3, TypeScript
- Tailwind CSS
- Laravel Reverb
- S3-compatible private storage

## Dokumentasi

- [Product Requirements](./docs/Prd.md)
- [Architecture](./docs/Architecture.md)
- [Product Design](./docs/Design.md)
- [Business Rules](./docs/Rules.md)
- [Database Schema](./docs/Schema.md)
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
[Branching.md](./Branching.md).

## Menjalankan Lokal

Belum tersedia karena aplikasi Laravel belum dibuat. Setelah scaffold tersedia,
bagian ini akan memuat kebutuhan environment, setup `.env`, migration, seeder,
worker, Reverb, dan perintah development yang benar-benar telah diverifikasi.

## Roadmap Build

1. Auth, role, organisasi, dan komisi.
2. Event, ticket type, dan inventori.
3. Checkout, reservation, dan payment adapter.
4. Ticket issuance, QR, dan email.
5. Scanner serta check-in realtime.
6. Dashboard, export, dan hardening.
7. Promo setelah core MVP stabil.

## Open Questions

- Provider sandbox pertama: Midtrans atau Xendit?
- Participant fee diaktifkan atau harga tiket dibuat all-in?
