# Walkthrough: Perbaikan & Fitur Manajemen Organisasi

## 1. Latar Belakang & Tujuan
Pembaruan ini bertujuan untuk memperbaiki beberapa *bug* (kesalahan) di halaman Organizer dan menambahkan fitur-fitur baru agar interaksi pengguna menjadi lebih baik. Beberapa masalah yang diselesaikan pada pembaruan ini meliputi:
- **Form Pembuatan Tipe Tiket & Promo (Gagal Simpan)**: Terjadi masalah `500 Internal Server Error` saat Organizer mencoba menyimpan tipe tiket atau promosi baru karena adanya validasi kolom waktu atau fungsi otorisasi yang tidak ada.
- **Filter Dashboard Mati**: Tombol filter "Semua Event" dan "30 Hari Terakhir" pada halaman Dashboard tidak berfungsi.
- **Halaman Pengaturan Hilang**: Menu Pengaturan di *sidebar* mengarah ke rute yang tidak valid sehingga menyebabkan *error* putih (Page not found).

## 2. Database & Schema
Tidak ada perubahan pada struktur *database* pada fase pembaruan ini. Namun, ada penyesuaian query pada Dashboard untuk menghindari *error* karena pemanggilan kolom yang salah.

### Perbaikan Error `tickets.order_id does not exist`
Sebelumnya pada `DashboardController.php`, terdapat query yang salah mengambil jumlah tiket terjual dari tabel `tickets` dengan menggunakan relasi `order_id` yang sebenarnya tidak ada (tabel `tickets` berelasi dengan `order_item_id`, bukan `order_id`).

Kode diperbaiki dengan mengambil total dari tabel `order_items`:
```diff
- SUM((SELECT count(*) FROM tickets WHERE tickets.order_id = orders.id)) as tickets_sold
+ SUM((SELECT SUM(quantity) FROM order_items WHERE order_items.order_id = orders.id)) as tickets_sold
```

## 3. Application Layer (Model & Logic)

### Penyesuaian `sales_start_at` dan `sales_end_at` pada Tipe Tiket
Saat menyimpan tipe tiket (Ticket Type), tabel database mewajibkan data waktu penjualan. Karena input ini belum dibuat di halaman antarmuka (frontend), maka *backend* otomatis memberikan nilai default saat pembuatan tiket agar penyimpanan tidak gagal.

**Perubahan pada `app/Http/Controllers/Organizer/TicketTypeController.php`:**
```diff
  $validated['capacity'] = $validated['quota'];
  unset($validated['quota']);

+ $validated['sales_start_at'] = $request->input('sales_start_at', now());
+ $validated['sales_end_at'] = $request->input('sales_end_at', $event->starts_at ?? now()->addMonth());
  
  $event->ticketTypes()->create($validated);
```

### Otorisasi Promosi menggunakan `Gate`
Sebelumnya `PromotionController` menggunakan pengecekan manual `$request->user()->canManageEvent($event)` yang menghasilkan *error* karena fungsi tersebut tidak tersedia. Otorisasi ini diubah menggunakan bawaan Laravel `Gate::authorize`.

**Perubahan pada `app/Http/Controllers/Organizer/PromotionController.php`:**
```diff
  public function store(Request $request, string $public_id)
  {
      $event = \App\Models\Event::where('public_id', $public_id)->firstOrFail();
-     abort_if(!$request->user()->canManageEvent($event), 403);
+     \Illuminate\Support\Facades\Gate::authorize('update', $event);
```

### Filter Rentang Waktu dan Event di Dashboard
Di `DashboardController`, ditambahkan penerimaan parameter *request* `event_id` dan `time_range`. Controller ini kemudian mengatur variabel `$startDate` berdasarkan rentang yang dipilih ('today', '7days', '30days', '90days') untuk memfilter penjualan dan pesanan.

## 4. API/Routing & Frontend

### Routing untuk Pengaturan (Settings)
Routing untuk halaman Pengaturan Organizer di `routes/web.php` sebelumnya mengarah ke komponen Vue yang salah `Org/PlatformSettings`. Rute ini diperbarui dan diarahkan ke `SettingsController` baru yang menyajikan halaman dan menerima fungsi _Update_ (Ubah).

**Perubahan pada `routes/web.php`:**
```diff
- Route::get('/settings', function () { return Inertia::render('Org/PlatformSettings'); })->name('settings');
+ Route::get('/settings', [\App\Http\Controllers\Organizer\SettingsController::class, 'index'])->name('settings');
+ Route::put('/settings', [\App\Http\Controllers\Organizer\SettingsController::class, 'update'])->name('settings.update');
```

### Pembaruan UI Filter Dashboard
Pada `resources/js/Pages/Organizer/Dashboard.vue`, elemen `<select>` yang dulunya "mati" (*hardcoded*) diubah menjadi _dynamic_ menggunakan event `@change` yang akan memanggil fungsi `router.get()` (Inertia) untuk memberikan kueri filter pada halaman.

```vue
<select :value="filters.time_range" @change="e => onFilterChange('time_range', e)">
    <option value="today">Hari ini</option>
    <option value="7days">7 Hari Terakhir</option>
    <option value="30days">30 Hari Terakhir</option>
    <option value="90days">90 Hari Terakhir</option>
</select>
```

### Pembuatan Halaman Pengaturan (Settings)
File baru `resources/js/Pages/Organizer/Settings.vue` dibuat untuk menggantikan _error_. Halaman ini menyediakan _form_ menggunakan `useForm` dari Inertia. Komponen UI menggunakan komponen yang valid, contohnya `InputLabel` dan `InputError` (karena tidak ada `Label.vue`).

## 5. Testing
Beberapa pengujian fungsionalitas yang harus dipastikan aman:
- Mengisi pembuatan/pengeditan formulir tipe tiket baru (tersimpan ke tabel tanpa gagal).
- Menyimpan formulir pembuatan promo/diskon (tersimpan tanpa Error 500).
- Mengubah rentang waktu pada halaman *Dashboard* menjadi '7 Hari Terakhir' dan mengamati perubahan *Gross Sales* dan *Chart*.
- Klik tab "Pengaturan" pada menu kiri lalu mencoba menyimpan data _form_ nama dan kontak organisasi.
