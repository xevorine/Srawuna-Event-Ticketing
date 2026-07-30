<?php

use App\Http\Controllers\Api\CheckinController;
use App\Http\Controllers\Api\CheckoutController;
use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\OrderController;
use App\Http\Controllers\Api\PaymentController;
use App\Http\Controllers\Api\PlatformSettingController;
use App\Http\Controllers\Api\RefundController;
use App\Http\Controllers\Api\TicketController;
use App\Http\Controllers\Api\TicketTypeController;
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
            Route::post('/scan', [CheckinController::class, 'scan']);
            Route::get('/attempts', [CheckinController::class, 'attempts']);
            Route::get('/stats', [CheckinController::class, 'stats']);
        });

        Route::prefix('/{event}/staff')->group(function () {
            Route::get('/', [CheckinController::class, 'staff']);
            Route::post('/', [CheckinController::class, 'assignStaff']);
            Route::delete('/{user}', [CheckinController::class, 'removeStaff']);
        });
    });

    // Orders
    Route::prefix('orders')->group(function () {
        Route::get('/', [OrderController::class, 'index']);
        Route::get('/{order:public_id}', [OrderController::class, 'show']);
        Route::post('/{order:public_id}/cancel', [OrderController::class, 'cancel']);
        Route::post('/{order:public_id}/pay', [PaymentController::class, 'pay']);
        Route::post('/{order:public_id}/refund', [RefundController::class, 'store']);
        Route::post('/{order:public_id}/admin-refund', [RefundController::class, 'adminRefund']);
    });

    // Refunds
    Route::prefix('refunds')->group(function () {
        Route::get('/', [RefundController::class, 'index']);
        Route::get('/{refund:public_id}', [RefundController::class, 'show']);
        Route::post('/{refund:public_id}/review', [RefundController::class, 'review']);
    });

    // Admin
    Route::prefix('admin')->group(function () {
        Route::get('/settings', [PlatformSettingController::class, 'show']);
        Route::put('/settings', [PlatformSettingController::class, 'update']);
    });
});

// Public webhooks
Route::post('/webhooks/payment', [PaymentController::class, 'webhook']);

// Ticket Wallet (authenticated)
Route::middleware(['auth:sanctum'])->prefix('tickets')->group(function () {
    Route::get('/', [TicketController::class, 'index']);
    Route::get('/{ticket:public_id}', [TicketController::class, 'show']);
    Route::get('/{ticket:public_id}/qr', [TicketController::class, 'qr']);
    Route::get('/{ticket:public_id}/pdf', [TicketController::class, 'pdf']);
    Route::get('/{ticket:public_id}/online-access', [TicketController::class, 'onlineAccess']);
});
