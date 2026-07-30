<?php

namespace App\Console\Commands;

use App\Models\CheckinAttempt;
use App\Models\Event;
use Illuminate\Console\Command;

class PurgeOldCheckInAttempts extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'app:purge-check-in-attempts';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Purge check-in attempts for events that ended more than 90 days ago';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting to purge old check-in attempts...');

        // Find events that ended more than 90 days ago
        $cutoffDate = now()->subDays(90);

        // For MVP, we can directly delete attempts joining events or checking whereHas
        // The rule is: 90 days after events.ends_at
        
        $deletedCount = CheckinAttempt::whereHas('event', function ($query) use ($cutoffDate) {
            $query->where('ends_at', '<', $cutoffDate);
        })->delete();

        $this->info("Purged {$deletedCount} old check-in attempts.");
    }
}
