<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayContract;
use App\Models\Order;
use Exception;
use Midtrans\Config;
use Midtrans\Snap;

class MidtransGatewayAdapter implements PaymentGatewayContract
{
    public function __construct()
    {
        Config::$serverKey = config('services.midtrans.server_key');
        Config::$isProduction = (bool) config('services.midtrans.is_production', false);
        Config::$isSanitized = true;
        Config::$is3ds = true;
    }

    public function createTransaction(Order $order): array
    {
        $params = [
            'transaction_details' => [
                'order_id' => $order->public_id,
                'gross_amount' => (int) $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->user->name ?? 'Participant',
                'email' => $order->user->email ?? 'participant@srawuna.test',
            ],
            'expiry' => [
                'start_time' => now()->timezone('Asia/Jakarta')->format('Y-m-d H:i:s O'),
                'duration' => 15,
                'unit' => 'minutes',
            ],
            'callbacks' => [
                'finish' => route('orders.show', $order->public_id),
                'error' => route('orders.show', $order->public_id),
                'unfinish' => route('orders.show', $order->public_id),
            ],
        ];

        $transaction = Snap::createTransaction($params);

        return [
            'snap_token' => $transaction->token,
            'payment_url' => $transaction->redirect_url,
            'transaction_id' => $order->public_id,
        ];
    }

    public function verifyTransaction(string $transactionId): array
    {
        $status = \Midtrans\Transaction::status($transactionId);
        $transactionStatus = $status->transaction_status ?? 'pending';

        $mappedStatus = match ($transactionStatus) {
            'settlement', 'capture' => 'success',
            'deny', 'cancel', 'expire' => 'failed',
            default => 'pending',
        };

        return [
            'status' => $mappedStatus,
            'payload' => (array) $status,
        ];
    }

    public function refund(string $transactionId, int $amount, string $idempotencyKey): array
    {
        $params = [
            'refund_key' => $idempotencyKey,
            'amount' => $amount,
            'reason' => 'Refund requested',
        ];

        $response = \Midtrans\Transaction::refund($transactionId, $params);

        return [
            'status' => 'success',
            'provider_reference' => $response->refund_charge_id ?? null,
        ];
    }
}
