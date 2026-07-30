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

Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    if ($request->user()->isAdmin()) {
        return redirect()->route('admin.dashboard');
    }
    if ($request->user()->isOrganizer()) {
        return redirect()->route('organizer.dashboard');
    }
    return redirect()->route('tickets.index');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::get('/e/{event:slug}/checkout', [CheckoutController::class, 'create'])->name('checkout.create');
    Route::post('/e/{event:slug}/checkout', [CheckoutController::class, 'store'])->name('checkout.store');

    // Organizer Events
    Route::prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Organizer\DashboardController::class, 'index'])->name('dashboard');
        Route::get('/team', [\App\Http\Controllers\Organizer\TeamController::class, 'index'])->name('team.index');
        
        Route::get('/events', [\App\Http\Controllers\Organizer\EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [\App\Http\Controllers\Organizer\EventController::class, 'create'])->name('events.create');
        Route::post('/events', [\App\Http\Controllers\Organizer\EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event:public_id}/edit', [\App\Http\Controllers\Organizer\EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event:public_id}', [\App\Http\Controllers\Organizer\EventController::class, 'update'])->name('events.update');
        Route::post('/events/{event:public_id}/submit', [\App\Http\Controllers\Organizer\EventController::class, 'submit'])->name('events.submit');
        
        Route::get('/events/{event:public_id}/operations', [\App\Http\Controllers\Organizer\EventOperationsController::class, 'show'])->name('events.operations');
        Route::get('/events/{event:public_id}/scanner', function () {
            return Inertia::render('Scanner/Index');
        })->name('events.scanner');
        Route::post('/events/{event:public_id}/orders/{order:public_id}/refund', [\App\Http\Controllers\Organizer\OrderRefundController::class, 'store'])->name('events.orders.refund');
        
        Route::post('/events/{event:public_id}/ticket-types', [\App\Http\Controllers\Organizer\TicketTypeController::class, 'store'])->name('events.ticket-types.store');
        Route::put('/events/{event:public_id}/ticket-types/{ticket_type}', [\App\Http\Controllers\Organizer\TicketTypeController::class, 'update'])->name('events.ticket-types.update');
        Route::delete('/events/{event:public_id}/ticket-types/{ticket_type}', [\App\Http\Controllers\Organizer\TicketTypeController::class, 'destroy'])->name('events.ticket-types.destroy');

        // Exports
        Route::get('/exports', [\App\Http\Controllers\Organizer\ExportController::class, 'index'])->name('exports.index');
        Route::post('/exports', [\App\Http\Controllers\Organizer\ExportController::class, 'store'])->name('exports.store');
        Route::get('/exports/{export:public_id}', [\App\Http\Controllers\Organizer\ExportController::class, 'show'])->name('exports.show');
        Route::get('/exports/{export:public_id}/download', [\App\Http\Controllers\Organizer\ExportController::class, 'download'])->name('exports.download');
    });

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

// Admin Routes
Route::middleware(['auth', 'verified', 'admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [\App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/organizers', [\App\Http\Controllers\Admin\OrganizerController::class, 'index'])->name('organizers.index');
    Route::get('/events', [\App\Http\Controllers\Admin\EventController::class, 'index'])->name('events.index');
    Route::get('/categories', [\App\Http\Controllers\Admin\CategoryController::class, 'index'])->name('categories.index');
    Route::get('/transactions', [\App\Http\Controllers\Admin\TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/refunds', [\App\Http\Controllers\Admin\RefundController::class, 'index'])->name('refunds.index');
    Route::get('/users', [\App\Http\Controllers\Admin\UserController::class, 'index'])->name('users.index');
    Route::get('/settings', [\App\Http\Controllers\Admin\PlatformSettingController::class, 'index'])->name('settings.index');
});

require __DIR__.'/auth.php';
