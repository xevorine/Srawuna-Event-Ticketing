<?php

use App\Http\Controllers\Admin\CategoryController;
use App\Http\Controllers\Admin\OrganizerController;
use App\Http\Controllers\Admin\PlatformSettingController;
use App\Http\Controllers\Admin\RefundController;
use App\Http\Controllers\Admin\TransactionController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\CheckoutController;
use App\Http\Controllers\EventCatalogController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\Organizer\DashboardController;
use App\Http\Controllers\Organizer\EventController;
use App\Http\Controllers\Organizer\EventOperationsController;
use App\Http\Controllers\Organizer\ExportController;
use App\Http\Controllers\Organizer\OrderRefundController;
use App\Http\Controllers\Organizer\TeamController;
use App\Http\Controllers\Organizer\TicketTypeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\TicketController;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', [EventCatalogController::class, 'index'])->name('catalog.index');
Route::get('/e/{event:slug}', [EventCatalogController::class, 'show'])->name('catalog.show');

Route::get('/dashboard', function (Request $request) {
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
    Route::post('/e/{event:slug}/checkout/validate-promo', [CheckoutController::class, 'validatePromo'])->name('checkout.validate-promo');

    // Organizer Events
    Route::prefix('organizer')->name('organizer.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/team', [TeamController::class, 'index'])->name('team.index');
        Route::get('/settings', [\App\Http\Controllers\Organizer\SettingsController::class, 'index'])->name('settings');
        Route::put('/settings', [\App\Http\Controllers\Organizer\SettingsController::class, 'update'])->name('settings.update');

        Route::get('/events', [EventController::class, 'index'])->name('events.index');
        Route::get('/events/create', [EventController::class, 'create'])->name('events.create');
        Route::post('/events', [EventController::class, 'store'])->name('events.store');
        Route::get('/events/{event:public_id}/edit', [EventController::class, 'edit'])->name('events.edit');
        Route::put('/events/{event:public_id}', [EventController::class, 'update'])->name('events.update');
        Route::delete('/events/{event:public_id}', [EventController::class, 'destroy'])->name('events.destroy');
        Route::post('/events/{event:public_id}/submit', [EventController::class, 'submit'])->name('events.submit');

        Route::get('/events/{event:public_id}/operations', [EventOperationsController::class, 'show'])->name('events.operations');
        Route::get('/events/{event:public_id}/scanner', function () {
            return Inertia::render('Scanner/Index');
        })->name('events.scanner');
        Route::post('/events/{event:public_id}/orders/{order:public_id}/refund', [OrderRefundController::class, 'store'])->name('events.orders.refund');

        Route::post('/events/{event:public_id}/ticket-types', [TicketTypeController::class, 'store'])->name('events.ticket-types.store');
        Route::put('/events/{event:public_id}/ticket-types/{ticket_type}', [TicketTypeController::class, 'update'])->name('events.ticket-types.update');
        Route::delete('/events/{event:public_id}/ticket-types/{ticket_type}', [TicketTypeController::class, 'destroy'])->name('events.ticket-types.destroy');

        Route::post('/events/{event:public_id}/promotions', [App\Http\Controllers\Organizer\PromotionController::class, 'store'])->name('events.promotions.store');
        Route::put('/events/{event:public_id}/promotions/{promotion}', [App\Http\Controllers\Organizer\PromotionController::class, 'update'])->name('events.promotions.update');
        Route::delete('/events/{event:public_id}/promotions/{promotion}', [App\Http\Controllers\Organizer\PromotionController::class, 'destroy'])->name('events.promotions.destroy');

        // Exports
        Route::get('/exports', [ExportController::class, 'index'])->name('exports.index');
        Route::post('/exports', [ExportController::class, 'store'])->name('exports.store');
        Route::get('/exports/{export:public_id}', [ExportController::class, 'show'])->name('exports.show');
        Route::get('/exports/{export:public_id}/download', [ExportController::class, 'download'])->name('exports.download');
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
    Route::get('/', [App\Http\Controllers\Admin\DashboardController::class, 'index'])->name('dashboard');
    Route::get('/organizers', [OrganizerController::class, 'index'])->name('organizers.index');
    Route::post('/organizers/{organization:public_id}/verify', [OrganizerController::class, 'verify'])->name('organizers.verify');
    Route::get('/events', [App\Http\Controllers\Admin\EventController::class, 'index'])->name('events.index');
    Route::post('/events/{event:public_id}/moderate', [App\Http\Controllers\Admin\EventController::class, 'moderate'])->name('events.moderate');
    Route::get('/categories', [CategoryController::class, 'index'])->name('categories.index');
    Route::get('/transactions', [TransactionController::class, 'index'])->name('transactions.index');
    Route::get('/refunds', [RefundController::class, 'index'])->name('refunds.index');
    Route::get('/users', [UserController::class, 'index'])->name('users.index');
    Route::post('/users/{user:public_id}/toggle-organizer', [UserController::class, 'toggleOrganizer'])->name('users.toggle-organizer');
    Route::get('/settings', [PlatformSettingController::class, 'index'])->name('settings.index');
    Route::put('/settings', [PlatformSettingController::class, 'update'])->name('settings.update');

    Route::get('/audit', [App\Http\Controllers\Admin\AuditLogController::class, 'index'])->name('audit');
    Route::get('/health', [App\Http\Controllers\Admin\HealthController::class, 'index'])->name('health');
});

// OAuth Routes
Route::middleware('guest')->group(function () {
    Route::get('auth/google/redirect', [\App\Http\Controllers\Auth\SocialiteController::class, 'redirect'])->name('google.redirect');
    Route::get('auth/google/callback', [\App\Http\Controllers\Auth\SocialiteController::class, 'callback'])->name('google.callback');
});

// Midtrans Webhook
Route::post('/webhooks/midtrans', [App\Http\Controllers\MidtransWebhookController::class, 'handle'])->name('webhooks.midtrans');

// Mock Payment (Development Only)
Route::get('/mock-payment/{transactionId}', [App\Http\Controllers\MockPaymentController::class, 'show'])->name('mock-payment.show');
Route::post('/mock-payment/{transactionId}/confirm', [App\Http\Controllers\MockPaymentController::class, 'confirm'])->name('mock-payment.confirm');

// End of routes

// End of routes

require __DIR__.'/auth.php';
