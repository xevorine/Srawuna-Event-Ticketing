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

        // Find Order by public_id (which was passed as order_id)
        $order = Order::where('public_id', $orderId)->with('items.ticketType')->first();

        if (!$order) {
            Log::error('Order not found for Midtrans webhook', ['order_id' => $orderId]);
            return response()->json(['message' => 'Order not found'], 404);
        }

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
