<?php

use App\Http\Controllers\Api\EventController;
use App\Http\Controllers\Api\TicketTypeController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('events')->group(function () {
    Route::post('/', [EventController::class, 'store']);
    Route::put('/{event}', [EventController::class, 'update']);
    Route::post('/{event}/submit', [EventController::class, 'submit']);
    Route::post('/{event}/review', [EventController::class, 'review']);
    Route::post('/{event}/cancel', [EventController::class, 'cancel']);

    Route::get('/{event}/ticket-types', [TicketTypeController::class, 'index']);
    Route::post('/{event}/ticket-types', [TicketTypeController::class, 'store']);
    Route::get('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'show']);
    Route::put('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'update']);
    Route::delete('/{event}/ticket-types/{ticket_type}', [TicketTypeController::class, 'destroy']);
});
