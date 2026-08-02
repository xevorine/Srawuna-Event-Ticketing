# Feature Updates: Catalog Rename & Midtrans Payment Integration

Dokumentasi ini menjelaskan secara mendalam perbaikan dan peningkatan yang telah diimplementasikan pada integrasi pembayaran Midtrans, skema database, penanganan webhook, serta perbaikan UI & TypeScript.

---

## 1. Latar Belakang / Tujuan

Dalam proses pengujian integrasi pembayaran Midtrans Sandbox, beberapa masalah kritis ditemukan:
1. **Error Validasi UUID PostgreSQL (500 Server Error)**: Midtrans mengirimkan notifikasi uji coba (*notification test*) dengan format `order_id` seperti `payment_notif_test_M247573340_...`. Ketika backend mencoba mencari order menggunakan ID ini pada kolom bertipe `UUID`, PostgreSQL melemparkan exception `SQLSTATE[22P02]: invalid input syntax for type uuid`.
2. **Variabel Undefined pada Transaksi Order**: Saat membuat order tanpa kode promo, transaksi `DB::transaction()` pada `CreateOrder` gagal karena variabel `$promotionCode` tidak teroper ke dalam *closure scope* (`use`).
3. **Tombol Pembayaran Midtrans Hilang**: Frontend `Orders/Show.vue` memerlukan `snapToken` untuk memunculkan tombol **"Bayar Sekarang (Midtrans)"**. Namun, aksi `InitiatePayment` sebelumnya lupa menyimpan `payload` (yang berisi `snap_token`) ke tabel `payment_attempts`.
4. **Bug Tampilan `RpNaN`**: Komponen Vue membaca properti `item.total_price` yang tidak ada pada model `OrderItem` (seharusnya `subtotal`), sehingga menghasilkan output `RpNaN`.
5. **Redirect ke `example.com` saat Expired/Cancel**: `MidtransGatewayAdapter` hanya menyertakan callback URL `finish`. Ketika pembayaran dibatalkan atau kedaluwarsa, Midtrans jatuh kembali (*fallback*) ke URL default dashboard (`example.com`).

Tujuan dari perubahan ini adalah untuk menyelesaikan seluruh permasalahan di atas secara menyeluruh, aman, dan dapat diandalkan baik pada environment sandbox maupun produksi.

---

## 2. Database & Schema

### Migrasi & Constraint
Untuk menangani `order_id` dari Midtrans yang tidak selalu berbentuk UUID (terutama pada tes notifikasi webhook), kita menambahkan kolom `provider_order_id` pada tabel `payment_attempts`.

#### [NEW] [2026_08_02_083005_add_provider_order_id_to_payment_attempts_table.php](file:///d:/Work/Srawuna-Event-Ticketing/database/migrations/2026_08_02_083005_add_provider_order_id_to_payment_attempts_table.php)
```php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->string('provider_order_id')->nullable()->unique()->after('order_id');
        });
    }

    public function down(): void
    {
        Schema::table('payment_attempts', function (Blueprint $table) {
            $table->dropColumn('provider_order_id');
        });
    }
};
```
* **Alasan Tipe Data**: `provider_order_id` menggunakan tipe `string` (bukan `uuid`) agar mampu menampung ID transaksi eksternal dalam format apapun dari payment gateway (misalnya `payment_notif_test_...` atau string alfanumerik khusus).
* **Constraints**: `nullable()` karena untuk transaksi yang belum diproses provider mungkin belum memiliki ID spesifik, dan `unique()` untuk mencegah duplikasi notifikasi.

#### [MODIFY] [PaymentAttempt.php](file:///d:/Work/Srawuna-Event-Ticketing/app/Models/PaymentAttempt.php)
Properti `$fillable` diperbarui untuk mendaftarkan `provider_order_id`:
```php
protected $fillable = [
    'public_id',
    'provider_order_id', // Ditambahkan
    'order_id',
    'gateway',
    'transaction_id',
    'amount',
    'status',
    'payment_method',
    'payload',
];
```

---

## 3. Application Layer (Model & Logic)

### Inisialisasi Payment Attempt dengan Payload & Provider ID
Pada kelas `InitiatePayment`, kita memastikan bahwa `provider_order_id` dan `payload` lengkap disimpan saat pembuatan `PaymentAttempt`. `payload` ini sangat vital karena menyimpan `snap_token` yang dibutuhkan oleh frontend Vue.

#### [MODIFY] [InitiatePayment.php](file:///d:/Work/Srawuna-Event-Ticketing/app/Actions/Payments/InitiatePayment.php)
```php
// Dari:
PaymentAttempt::create([
    'order_id' => $order->id,
    'gateway' => get_class($this->gateway),
    'transaction_id' => $response['transaction_id'],
    'amount' => $order->total_amount,
    'status' => PaymentAttempt::STATUS_PENDING,
]);

// Menjadi:
PaymentAttempt::create([
    'order_id' => $order->id,
    'gateway' => get_class($this->gateway),
    'provider_order_id' => $response['transaction_id'],
    'transaction_id' => $response['transaction_id'],
    'amount' => $order->total_amount,
    'status' => PaymentAttempt::STATUS_PENDING,
    'payload' => $response, // Menyimpan snap_token & redirect_url
]);
```

### Perbaikan Closure Scope pada Creation Order
Variabel `$promotionCode` harus diteruskan ke dalam *closure* `DB::transaction()` agar tidak memicu *undefined variable error* saat order dibuat tanpa promo.

#### [MODIFY] [CreateOrder.php](file:///d:/Work/Srawuna-Event-Ticketing/app/Actions/Orders/CreateOrder.php)
```php
// Dari:
return DB::transaction(function () use ($user, $event, $tickets) {

// Menjadi:
return DB::transaction(function () use ($user, $event, $tickets, $promotionCode) {
```

### Perbaikan Callback URLs Midtrans Snap
Menambahkan penanganan rute callback untuk semua kondisi pembayaran (`finish`, `error`, dan `unfinish`) agar pengguna tidak terlempar ke `example.com` ketika menekan tombol pembatalan atau transaksi kedaluwarsa.

#### [MODIFY] [MidtransGatewayAdapter.php](file:///d:/Work/Srawuna-Event-Ticketing/app/Services/Payments/MidtransGatewayAdapter.php)
```php
// Dari:
'callbacks' => [
    'finish' => route('orders.show', $order->public_id),
],

// Menjadi:
'callbacks' => [
    'finish' => route('orders.show', $order->public_id),
    'error' => route('orders.show', $order->public_id),
    'unfinish' => route('orders.show', $order->public_id),
],
```

---

## 4. API, Webhook & Routing

### Pencarian Safe-UUID & Tes Webhook Payload
Pada `MidtransWebhookController`, kita memperbaiki alur pencarian `PaymentAttempt` dan `Order`. Sebelum melakukan kueri langsung terhadap kolom UUID PostgreSQL, kita memvalidasi apakah `order_id` dari Midtrans memenuhi format UUID menggunakan `Str::isUuid()`. Selain itu, payload uji coba dari Midtrans disaring untuk langsung mengembalikan respon `200 OK`.

#### [MODIFY] [MidtransWebhookController.php](file:///d:/Work/Srawuna-Event-Ticketing/app/Http/Controllers/MidtransWebhookController.php)
```php
$orderId = (string) $request->input('order_id');

// 1. Respon langsung untuk payload testing dari Midtrans Dashboard
if (str_starts_with($orderId, 'payment_notif_test_')) {
    Log::info('Midtrans test webhook received', ['order_id' => $orderId]);
    return response()->json(['message' => 'Test webhook received successfully'], 200);
}

// 2. Pencarian aman: Cari via provider_order_id terlebih dahulu
$query = PaymentAttempt::query()->where('provider_order_id', $orderId);

// 3. Hanya cari via primary key / relation jika string benar-benar format UUID
if (\Illuminate\Support\Str::isUuid($orderId)) {
    $query->orWhere('transaction_id', $orderId);
}

$paymentAttempt = $query->first();
```

---

## 5. Frontend & Build TypeScript Fixes

### Perbaikan Properti Subtotal pada Order Summary
Pada halaman rincian pesanan, properti harga tiket diubah dari `item.total_price` menjadi `item.subtotal` sesuai dengan skema atribut model `OrderItem`.

#### [MODIFY] [Show.vue](file:///d:/Work/Srawuna-Event-Ticketing/resources/js/Pages/Orders/Show.vue)
```vue
<!-- Dari: -->
<span class="text-gray-900">{{ formatCurrency(item.total_price) }}</span>

<!-- Menjadi: -->
<span class="text-gray-900">{{ formatCurrency(item.subtotal) }}</span>
```

### Perbaikan Type Checking pada Admin Users Index
Menambahkan penentuan tipe eksplisit `(r: any)` pada callback `.some()` agar kompilator `vue-tsc` dapat menyelesaikan proses build tanpa error `TS7006: Parameter 'r' implicitly has an 'any' type`.

#### [MODIFY] [Index.vue](file:///d:/Work/Srawuna-Event-Ticketing/resources/js/Pages/Admin/Users/Index.vue)
```vue
<!-- Dari: -->
<span v-if="user.roles.some(r => r.name === 'admin')" ...

<!-- Menjadi: -->
<span v-if="user.roles.some((r: any) => r.name === 'admin')" ...
```

---

## 6. Testing & Verifikasi

Skenario pengujian yang dilakukan:
1. **Pengujian Checkout Tanpa Promo**: Memastikan order berhasil dibuat tanpa melempar error `undefined variable $promotionCode`.
2. **Pengujian Midtrans Webhook Notification Test**: Mengirimkan webhook uji coba dari Midtrans Sandbox Settings ke URL tunneling Cloudflare (`/webhooks/midtrans`). Dipastikan mengembalikan status `200 OK` tanpa error sintaks UUID PostgreSQL (`SQLSTATE[22P02]`).
3. **Pengujian Tombol Snap Midtrans & Redirection**:
   - Memastikan tombol **"Bayar Sekarang (Midtrans)"** muncul pada pesanan baru.
   - Memastikan saat status transaksi *Expired* atau *Cancelled*, pengguna diarahkan kembali ke `http://localhost:8000/orders/{public_id}` dan bukan ke `example.com`.
4. **Verifikasi Kompilasi Frontend**: Menjalankan `npm run build` dan mengonfirmasi seluruh komponen Vue dan TypeScript berhasil dikompilasi tanpa error.
