<?php

use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('exports:cleanup')->daily();
Schedule::command('app:send-event-reminders')->hourly();
Schedule::command('app:repair-missed-tickets')->daily();
Schedule::command('app:purge-check-in-attempts')->daily();
