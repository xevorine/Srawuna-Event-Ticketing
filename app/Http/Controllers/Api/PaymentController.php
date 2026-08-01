<?php

namespace App\Http\Controllers\Api;

use App\Actions\Payments\HandleWebhook;
use App\Actions\Payments\InitiatePayment;
use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function pay(Request $request, Order $order, InitiatePayment $initiatePayment)
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        try {
            $result = $initiatePayment->execute($order);

            return response()->json($result);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }

    public function webhook(Request $request, HandleWebhook $handleWebhook)
    {
        $transactionId = $request->input('order_id'); // Midtrans uses order_id
        $statusCode = $request->input('status_code');
        $grossAmount = $request->input('gross_amount');
        $signatureKey = $request->input('signature_key');

        if (! $transactionId || ! $statusCode || ! $grossAmount || ! $signatureKey) {
            return response()->json(['message' => 'Invalid payload'], 400);
        }

        $serverKey = config('services.midtrans.server_key');

        // Midtrans signature verification
        if ($serverKey) {
            $expectedSignature = hash('sha512', $transactionId . $statusCode . $grossAmount . $serverKey);
            if ($expectedSignature !== $signatureKey) {
                return response()->json(['message' => 'Invalid signature'], 403);
            }
        }

        try {
            $handleWebhook->execute($transactionId, $request->all());

            return response()->json(['message' => 'Webhook processed']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
