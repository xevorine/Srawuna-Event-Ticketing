<?php

namespace App\Services\Payments;

use App\Contracts\PaymentGatewayContract;
use App\Models\Order;
use Illuminate\Support\Str;

class MockGatewayAdapter implements PaymentGatewayContract
{
    public function createTransaction(Order $order): array
    {
        // Mock generating an external transaction ID
        $transactionId = 'mock-'.Str::uuid()->toString();

        return [
            'snap_token' => null,
            'payment_url' => url("/mock-payment/{$transactionId}"),
            'transaction_id' => $transactionId,
        ];
    }

    public function verifyTransaction(string $transactionId): array
    {
        // In a real adapter, this would hit the external API.
        // For mock, we'll just pretend it's success.
        return [
            'status' => 'success',
            'payload' => [
                'transaction_id' => $transactionId,
                'mock_status' => 'settlement',
            ],
        ];
    }

    public function refund(string $transactionId, int $amount, string $idempotencyKey): array
    {
        return [
            'status' => 'success',
            'provider_reference' => 'mock-refund-'.Str::uuid()->toString(),
        ];
    }
}
