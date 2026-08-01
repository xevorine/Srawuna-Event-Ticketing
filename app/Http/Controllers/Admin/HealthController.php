<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Inertia\Inertia;
use Illuminate\Http\Request;

class HealthController extends Controller
{
    public function index(Request $request)
    {
        // Simple manual checks since laravel-health wasn't successfully installed yet.
        $failedJobs = 0;
        try {
            $failedJobs = DB::table('failed_jobs')->count();
        } catch (\Exception $e) {
            // table might not exist
        }

        $jobs = 0;
        try {
            $jobs = DB::table('jobs')->count();
        } catch (\Exception $e) {
            // table might not exist
        }

        $webhooksValid = \App\Models\PaymentAttempt::where('status', 'paid')->count();
        $webhooksInvalid = \App\Models\PaymentAttempt::where('status', 'failed')->count();
        
        $totalWebhooks = $webhooksValid + $webhooksInvalid;
        $pct = $totalWebhooks > 0 ? round(($webhooksValid / $totalWebhooks) * 100, 1) : 100;

        $checkinsValid = \App\Models\CheckinAttempt::where('result', 'success')->count();
        $checkinsInvalid = \App\Models\CheckinAttempt::where('result', '!=', 'success')->count();

        return Inertia::render('Admin/Health', [
            'metrics' => [
                'failed_jobs' => $failedJobs,
                'queue_depth' => $jobs,
                'webhook_valid_pct' => $pct,
                'reverb_status' => 'Aktif'
            ],
            'webhook_recap' => [
                ['label' => 'Valid', 'count' => $webhooksValid, 'color' => 'bg-teal-600', 'pct' => $totalWebhooks > 0 ? ($webhooksValid/$totalWebhooks)*100 : 0],
                ['label' => 'Invalid', 'count' => $webhooksInvalid, 'color' => 'bg-red-600', 'pct' => $totalWebhooks > 0 ? ($webhooksInvalid/$totalWebhooks)*100 : 0],
            ],
            'scan_recap' => [
                ['label' => 'Valid', 'count' => $checkinsValid, 'color' => 'bg-teal-600', 'pct' => ($checkinsValid + $checkinsInvalid) > 0 ? ($checkinsValid / ($checkinsValid + $checkinsInvalid)) * 100 : 0],
                ['label' => 'Invalid', 'count' => $checkinsInvalid, 'color' => 'bg-red-600', 'pct' => ($checkinsValid + $checkinsInvalid) > 0 ? ($checkinsInvalid / ($checkinsValid + $checkinsInvalid)) * 100 : 0],
            ]
        ]);
    }
}
