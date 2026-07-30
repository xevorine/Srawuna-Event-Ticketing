<?php

use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EventCatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [EventCatalogController::class, 'index'])->name('catalog.index');
Route::get('/e/{event:slug}', [EventCatalogController::class, 'show'])->name('catalog.show');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/e/{event:slug}/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/e/{event:slug}/checkout', [CheckoutController::class, 'store'])->name('checkout.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

    // Tickets Wallet
    Route::get('/tickets', [TicketController::class, 'index'])->name('tickets.index');
    Route::get('/tickets/{ticket:public_id}', [TicketController::class, 'show'])->name('tickets.show');
    Route::get('/tickets/{ticket:public_id}/pdf', [TicketController::class, 'pdf'])->name('tickets.pdf');

    // Order History
    Route::get('/orders', [OrderController::class, 'index'])->name('orders.index');
    Route::get('/orders/{order:public_id}', [OrderController::class, 'show'])->name('orders.show');
});

require __DIR__.'/auth.php';
