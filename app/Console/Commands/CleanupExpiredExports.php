<?php

namespace App\Console\Commands;

use App\Models\ReportExport;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

class CleanupExpiredExports extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'exports:cleanup';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Clean up expired report exports';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $exports = ReportExport::whereNotNull('expires_at')
            ->where('expires_at', '<', now())
            ->get();

        foreach ($exports as $export) {
            if ($export->file_path && Storage::disk('private')->exists($export->file_path)) {
                Storage::disk('private')->delete($export->file_path);
            }
            $export->delete();
        }

        $this->info("Cleaned up {$exports->count()} expired exports.");
    }
}
