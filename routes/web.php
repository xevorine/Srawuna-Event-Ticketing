<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

use App\Http\Controllers\EventCatalogController;

Route::get('/', [EventCatalogController::class, 'index'])->name('catalog.index');
Route::get('/e/{event:slug}', [EventCatalogController::class, 'show'])->name('catalog.show');

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/e/{event:slug}/checkout', [\App\Http\Controllers\CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/e/{event:slug}/checkout', [\App\Http\Controllers\CheckoutController::class, 'store'])->name('checkout.store');
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

require __DIR__.'/auth.php';
