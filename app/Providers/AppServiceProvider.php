<?php

namespace App\Providers;

use App\Events\OrderPaid;
use App\Listeners\IssueTicketsOnOrderPaid;
use App\Models\User;
use Illuminate\Database\Schema\Grammars\PostgresGrammar;
use Illuminate\Support\Facades\Event;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\Fluent;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        PostgresGrammar::macro('typeCitext', function (Fluent $column) {
            return 'citext';
        });

        Vite::prefetch(concurrency: 3);

        // Domain Events
        Event::listen(OrderPaid::class, IssueTicketsOnOrderPaid::class);

        Gate::define('admin', function (User $user) {
            return $user->isAdmin();
        });

        Gate::define('organizer', function (User $user) {
            return $user->isOrganizer();
        });

        Gate::define('participant', function (User $user) {
            return $user->isParticipant();
        });
    }
}
