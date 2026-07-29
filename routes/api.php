<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\EventController;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::prefix('events')->group(function () {
    Route::post('/', [EventController::class, 'store']);
    Route::put('/{event}', [EventController::class, 'update']);
    Route::post('/{event}/submit', [EventController::class, 'submit']);
    Route::post('/{event}/review', [EventController::class, 'review']);
    Route::post('/{event}/cancel', [EventController::class, 'cancel']);
});
