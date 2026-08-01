<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayContract;
use App\Models\Order;
use Exception;
use Illuminate\Support\Facades\Http;

class MidtransGatewayAdapter implements PaymentGatewayContract
{
    private string $serverKey;
    private bool $isProduction;

    public function __construct()
    {
        $this->serverKey = config('services.midtrans.server_key');
        $this->isProduction = config('services.midtrans.is_production', false);
    }

    private function getBaseUrl(string $type = 'snap'): string
    {
        $subdomain = $this->isProduction ? 'app' : 'app.sandbox';
        if ($type === 'core') {
            $subdomain = $this->isProduction ? 'api' : 'api.sandbox';
        }

        return "https://{$subdomain}.midtrans.com";
    }

    public function createTransaction(Order $order): array
    {
        $url = $this->getBaseUrl('snap').'/snap/v1/transactions';

        $payload = [
            'transaction_details' => [
                'order_id' => $order->order_number, // Unique for Midtrans
                'gross_amount' => $order->total_amount,
            ],
            'customer_details' => [
                'first_name' => $order->buyer_name,
                'email' => $order->buyer_email,
                'phone' => $order->buyer_phone,
            ],
            'enabled_payments' => ['gopay', 'shopeepay', 'other_qris'], // Only QRIS as requested
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->post($url, $payload);

        if (! $response->successful()) {
            throw new Exception('Failed to create Midtrans transaction: '.$response->body());
        }

        $data = $response->json();

        return [
            'payment_url' => $data['redirect_url'],
            'transaction_id' => $order->order_number,
        ];
    }

    public function verifyTransaction(string $transactionId): array
    {
        $url = $this->getBaseUrl('core')."/v2/{$transactionId}/status";

        $response = Http::withBasicAuth($this->serverKey, '')
            ->get($url);

        if (! $response->successful()) {
            throw new Exception('Failed to verify Midtrans transaction: '.$response->body());
        }

        $data = $response->json();
        $status = $data['transaction_status'] ?? 'pending';

        $mappedStatus = match ($status) {
            'settlement', 'capture' => 'success',
            'deny', 'cancel', 'expire' => 'failed',
            default => 'pending',
        };

        return [
            'status' => $mappedStatus,
            'payload' => $data,
        ];
    }

    public function refund(string $transactionId, int $amount, string $idempotencyKey): array
    {
        $url = $this->getBaseUrl('core')."/v2/{$transactionId}/refund";

        $payload = [
            'amount' => $amount,
            'reason' => 'Refund requested',
            'refund_key' => $idempotencyKey,
        ];

        $response = Http::withBasicAuth($this->serverKey, '')
            ->post($url, $payload);

        if (! $response->successful()) {
            throw new Exception('Failed to refund Midtrans transaction: '.$response->body());
        }

        $data = $response->json();

        return [
            'status' => 'success',
            'provider_reference' => $data['refund_charge_id'] ?? null,
        ];
    }
}
