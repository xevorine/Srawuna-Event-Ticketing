<?php

namespace App\Http\Controllers;

use App\Events\OrderPaid;
use App\Models\Order;
use App\Models\PaymentAttempt;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MidtransWebhookController extends Controller
{
    public function handle(Request $request)
    {
        $payload = $request->all();

        $orderId = $payload['order_id'] ?? null;
        $statusCode = $payload['status_code'] ?? null;
        $grossAmount = $payload['gross_amount'] ?? null;
        $signatureKey = $payload['signature_key'] ?? null;

        if (!$orderId || !$statusCode || !$grossAmount || !$signatureKey) {
            return response()->json(['message' => 'Invalid payload structure'], 400);
        }

        $serverKey = config('services.midtrans.server_key');
        $expectedSignature = hash('sha512', $orderId . $statusCode . $grossAmount . $serverKey);

        if (!hash_equals($expectedSignature, $signatureKey)) {
            Log::warning('Midtrans webhook invalid signature', ['payload' => $payload]);
            return response()->json(['message' => 'Invalid signature'], 403);
        }

        $transactionStatus = $payload['transaction_status'] ?? null;
        $fraudStatus = $payload['fraud_status'] ?? null;

        $orderIdStr = (string) $request->input('order_id');

        $query = PaymentAttempt::query()->where('provider_order_id', $orderIdStr);

        // Hanya cari melalui primary key (atau public_id order) kalau formatnya benar-benar UUID
        if (\Illuminate\Support\Str::isUuid($orderIdStr)) {
            $query->orWhereHas('order', function ($q) use ($orderIdStr) {
                $q->where('public_id', $orderIdStr);
            });
        }

        $paymentAttempt = $query->first();

        if (! $paymentAttempt) {
            Log::warning('Midtrans payment attempt not found', [
                'order_id' => $orderIdStr,
                'transaction_status' => $transactionStatus,
            ]);

            // Notifikasi pengujian Midtrans tetap perlu menerima HTTP 200
            return response()->json(['message' => 'Notification accepted'], 200);
        }

        $order = Order::with('items.ticketType')->find($paymentAttempt->order_id);


        // Idempotency check: if order is already paid, return 200 OK
        if ($order->status === Order::STATUS_PAID) {
            return response()->json(['message' => 'Order already processed']);
        }

        // Map Midtrans status
        $isSuccess = false;
        if ($transactionStatus === 'capture') {
            if ($fraudStatus === 'accept') {
                $isSuccess = true;
            }
        } elseif ($transactionStatus === 'settlement') {
            $isSuccess = true;
        }

        if ($isSuccess) {
            DB::transaction(function () use ($order, $payload) {
                $order->update(['status' => Order::STATUS_PAID]);

                // Update payment attempts
                PaymentAttempt::where('order_id', $order->id)->update([
                    'status' => PaymentAttempt::STATUS_SUCCESS,
                    'payment_method' => $payload['payment_type'] ?? 'midtrans',
                    'payload' => $payload,
                ]);

                // Finalize inventory
                foreach ($order->items as $item) {
                    $item->ticketType->decrement('reserved_quantity', $item->quantity);
                    $item->ticketType->increment('sold_quantity', $item->quantity);
                }
            });

            OrderPaid::dispatch($order);

            Log::info('Order paid via Midtrans Webhook', ['order_id' => $order->public_id]);
        } elseif (in_array($transactionStatus, ['cancel', 'deny', 'expire'])) {
            DB::transaction(function () use ($order, $payload) {
                $order->update(['status' => Order::STATUS_CANCELLED]);

                PaymentAttempt::where('order_id', $order->id)->update([
                    'status' => PaymentAttempt::STATUS_FAILED,
                    'payload' => $payload,
                ]);

                // Release inventory
                foreach ($order->items as $item) {
                    $item->ticketType->release($item->quantity);
                }
            });
        }

        return response()->json(['status' => 'success']);
    }
}
