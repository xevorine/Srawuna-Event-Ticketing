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
}
