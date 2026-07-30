<?php

namespace App\Contracts;

use App\Models\Order;

interface PaymentGatewayContract
{
    /**
     * Create a payment transaction for an order.
     *
     * @param Order $order
     * @return array Returns an array containing the 'payment_url' and 'transaction_id'.
     */
    public function createTransaction(Order $order): array;

    /**
     * Verify a transaction status from the gateway.
     *
     * @param string $transactionId
     * @return array Returns an array containing 'status' and 'payload'.
     */
    public function verifyTransaction(string $transactionId): array;

    /**
     * Process a refund for a payment.
     *
     * @param string $transactionId  The original transaction/provider reference.
     * @param int    $amount         Amount to refund in smallest currency unit.
     * @param string $idempotencyKey Unique key to prevent duplicate refunds.
     * @return array{status: string, provider_reference: ?string}
     */
    public function refund(string $transactionId, int $amount, string $idempotencyKey): array;
}
