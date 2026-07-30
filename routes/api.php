<?php

use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketTypeController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:sanctum'])->group(function () {
    Route::get('/user', function (Request $request) {
        return $request->user()->load('roles', 'organizations');
    });

    Route::prefix('events')->group(function () {
        Route::post('/', [EventController::class, 'store']);
        Route::put('/{event}', [EventController::class, 'update']);
        Route::post('/{event}/submit', [EventController::class, 'submit']);
        Route::post('/{event}/review', [EventController::class, 'review']);
        Route::post('/{event}/cancel', [EventController::class, 'cancel']);

        Route::get('/{event}/ticket-types', [TicketTypeController::class, 'index']);
        
        // Checkout
        Route::post('/{event}/checkout', [CheckoutController::class, 'store']);
        
        Route::post('/{event}/ticket-types', [TicketTypeController::class, 'store']);
        Route::get('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'show']);
        Route::put('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'update']);
        Route::delete('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'destroy']);

        // Check-in & Staff
        Route::prefix('/{event}/checkin')->group(function () {
            Route::post('/scan', [\App\Http\Controllers\Api\CheckinController::class, 'scan']);
            Route::get('/attempts', [\App\Http\Controllers\Api\CheckinController::class, 'attempts']);
            Route::get('/stats', [\App\Http\Controllers\Api\CheckinController::class, 'stats']);
        });

        Route::prefix('/{event}/staff')->group(function () {
            Route::get('/', [\App\Http\Controllers\Api\CheckinController::class, 'staff']);
            Route::post('/', [\App\Http\Controllers\Api\CheckinController::class, 'assignStaff']);
            Route::delete('/{user}', [\App\Http\Controllers\Api\CheckinController::class, 'removeStaff']);
        });
    });

    // Orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::get('/{order:public_id}', [OrderController::class, 'show']);
        Route::post('/{order:public_id}/cancel', [OrderController::class, 'cancel']);
        Route::post('/{order:public_id}/pay', [\App\Http\Controllers\Api\PaymentController::class, 'pay']);
        Route::post('/{order:public_id}/refund', [\App\Http\Controllers\Api\RefundController::class, 'store']);
        Route::post('/{order:public_id}/admin-refund', [\App\Http\Controllers\Api\RefundController::class, 'adminRefund']);
    });

    // Refunds
    Route::prefix('refunds')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\RefundController::class, 'index']);
        Route::get('/{refund:public_id}', [\App\Http\Controllers\Api\RefundController::class, 'show']);
        Route::post('/{refund:public_id}/review', [\App\Http\Controllers\Api\RefundController::class, 'review']);
    });
});

// Public webhooks
Route::post('/webhooks/payment', [\App\Http\Controllers\Api\PaymentController::class, 'webhook']);

// Ticket Wallet (authenticated)
Route::middleware(['auth:sanctum'])->prefix('tickets')->group(function () {
    Route::get('/', [TicketController::class, 'index']);
    Route::get('/{ticket:public_id}', [TicketController::class, 'show']);
    Route::get('/{ticket:public_id}/qr', [TicketController::class, 'qr']);
    Route::get('/{ticket:public_id}/pdf', [TicketController::class, 'pdf']);
    Route::get('/{ticket:public_id}/online-access', [TicketController::class, 'onlineAccess']);
});
