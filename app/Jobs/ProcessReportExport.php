<?php

namespace App\Jobs;

use App\Enums\ExportFormat;
use App\Enums\ExportStatus;
use App\Enums\ExportType;
use App\Models\ReportExport;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Queue\Queueable;
use Illuminate\Support\Facades\Storage;
use Throwable;

class ProcessReportExport implements ShouldQueue
{
    use Queueable;

    public $timeout = 600; // 10 minutes timeout for exports

    /**
     * Create a new job instance.
     */
    public function __construct(public ReportExport $export)
    {
        $this->onQueue('exports');
    }

    /**
     * Execute the job.
     */
    public function handle(): void
    {
        $this->export->update([
            'status' => ExportStatus::PROCESSING,
            'started_at' => now(),
        ]);

        try {
            $extension = $this->export->format->value;
            $filename = sprintf(
                'exports/%s/%s_%s.%s',
                $this->export->organization_id,
                $this->export->report_type->value,
                $this->export->public_id,
                $extension
            );

            // Implement actual generation
            if ($this->export->report_type === ExportType::ORDERS) {
                $exportClass = new \App\Exports\OrdersExport($this->export);
            } else {
                $exportClass = new \App\Exports\TicketsExport($this->export);
            }

            $rowCount = $exportClass->query()->count();
            \Maatwebsite\Excel\Facades\Excel::store($exportClass, $filename, 'private');

            $this->export->update([
                'status' => ExportStatus::COMPLETED,
                'file_path' => $filename,
                'row_count' => $rowCount,
                'completed_at' => now(),
                'expires_at' => now()->addHours(24),
            ]);

        } catch (Throwable $e) {
            $this->export->update([
                'status' => ExportStatus::FAILED,
                'failure_reason' => $e->getMessage(),
                'completed_at' => now(),
            ]);
            
            throw $e;
        }
    }
}
