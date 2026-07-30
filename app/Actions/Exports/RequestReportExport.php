<?php

namespace App\Actions\Exports;

use App\Enums\ExportStatus;
use App\Jobs\ProcessReportExport;
use App\Models\Event;
use App\Models\Organization;
use App\Models\ReportExport;
use Illuminate\Support\Facades\Gate;

class RequestReportExport
{
    public function handle(
        Organization $organization,
        ?Event $event,
        string $reportType,
        string $format,
        ?array $filters = null,
    ): ReportExport {
        Gate::authorize('create', [ReportExport::class, $organization]);

        $export = ReportExport::create([
            'organization_id' => $organization->id,
            'event_id' => $event?->id,
            'requested_by' => auth()->id(),
            'report_type' => $reportType,
            'format' => $format,
            'filters' => $filters,
            'status' => ExportStatus::PENDING,
        ]);

        ProcessReportExport::dispatch($export);

        return $export;
    }
}
