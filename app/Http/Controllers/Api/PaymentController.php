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
        // In a real scenario, validate webhook signature here using $request->header(...)
        
        $transactionId = $request->input('transaction_id');
        
        if (!$transactionId) {
            return response()->json(['message' => 'Missing transaction_id'], 400);
        }

        try {
            $handleWebhook->execute($transactionId, $request->all());
            return response()->json(['message' => 'Webhook processed']);
        } catch (\Exception $e) {
            return response()->json(['message' => $e->getMessage()], 422);
        }
    }
}
