<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Foundation\Application;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function () {
    return Inertia::render('Welcome', [
        'canLogin' => Route::has('login'),
        'canRegister' => Route::has('register'),
        'laravelVersion' => Application::VERSION,
        'phpVersion' => PHP_VERSION,
    ]);
});

Route::get('/dashboard', function () {
    return Inertia::render('Dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

// Participant Dummy Routes
Route::get('/events', function () {
    return Inertia::render('Welcome');
})->name('events');

Route::get('/events/{id}', function ($id) {
    return Inertia::render('Event/EventDetail', ['id' => $id]);
})->name('events.detail');

Route::get('/events/{id}/tickets', function ($id) {
    return Inertia::render('Event/TicketSelection', ['id' => $id]);
})->name('events.tickets');

Route::get('/checkout', function () {
    return Inertia::render('Event/Checkout');
})->name('checkout');

Route::get('/payment/{id}', function ($id) {
    return Inertia::render('Event/PaymentStatus', ['id' => $id]);
})->name('payment.status');

Route::get('/my-tickets', function () {
    return Inertia::render('Participant/TicketWallet');
})->name('tickets.wallet');

Route::get('/orders', function () {
    return Inertia::render('Participant/OrderHistory');
})->name('orders.history');

Route::get('/scanner', function () {
    return Inertia::render('Scanner/Index');
})->name('scanner');

Route::get('/org/dashboard', function () {
    return Inertia::render('Org/Dashboard');
})->name('org.dashboard');

Route::get('/org/events', function () {
    return Inertia::render('Org/EventList');
})->name('org.events');

Route::get('/org/events/create', function () {
    return Inertia::render('Org/EventCreate');
})->name('org.events.create');

Route::get('/org/events/{id}', function () {
    return Inertia::render('Org/EventDetail');
})->name('org.events.detail');

Route::prefix('admin')->group(function () {
    Route::get('/', function () { return Inertia::render('Admin/Overview'); })->name('admin.overview');
    Route::get('/orgs', function () { return Inertia::render('Admin/OrgVerification'); })->name('admin.orgs');
    Route::get('/moderation', function () { return Inertia::render('Admin/Moderation'); })->name('admin.moderation');
    Route::get('/refunds', function () { return Inertia::render('Admin/Refunds'); })->name('admin.refunds');
    Route::get('/audit', function () { return Inertia::render('Admin/AuditLog'); })->name('admin.audit');
    Route::get('/platform', function () { return Inertia::render('Admin/PlatformSettings'); })->name('admin.platform');
    Route::get('/health', function () { return Inertia::render('Admin/Health'); })->name('admin.health');
    // Placeholders for User/Transaction/Categories
    Route::get('/transactions', function () { return Inertia::render('Admin/Overview'); })->name('admin.transactions');
    Route::get('/categories', function () { return Inertia::render('Admin/Overview'); })->name('admin.categories');
    Route::get('/users', function () { return Inertia::render('Admin/Overview'); })->name('admin.users');
});

require __DIR__.'/auth.php';
