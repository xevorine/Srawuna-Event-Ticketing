<?php

namespace App\Http\Controllers\Organizer;

use App\Actions\Exports\RequestReportExport;
use App\Enums\ExportStatus;
use App\Http\Controllers\Controller;
use App\Models\Event;
use App\Models\ReportExport;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExportController extends Controller
{
    public function index(Request $request)
    {
        $organization = $request->user()->organizations()->firstOrFail();
        Gate::authorize('viewAny', [ReportExport::class, $organization]);

        $exports = ReportExport::where('organization_id', $organization->id)
            ->latest()
            ->paginate(20);

        return response()->json($exports);
    }

    public function store(Request $request, RequestReportExport $action)
    {
        $organization = $request->user()->organizations()->firstOrFail();
        $validated = $request->validate([
            'event_id' => ['nullable', 'exists:events,id'],
            'report_type' => ['required', 'string'],
            'format' => ['required', 'string'],
            'filters' => ['nullable', 'array'],
        ]);

        $eventId = $validated['event_id'] ?? null;
        $event = $eventId ? Event::find($eventId) : null;

        $export = $action->handle(
            $organization,
            $event,
            $validated['report_type'],
            $validated['format'],
            $validated['filters'] ?? null
        );

        return response()->json($export, 201);
    }

    public function show(Request $request, ReportExport $export)
    {
        $organization = $request->user()->organizations()->firstOrFail();
        Gate::authorize('view', $export);

        if ($export->organization_id !== $organization->id) {
            abort(404);
        }

        return response()->json($export);
    }

    public function download(Request $request, ReportExport $export): StreamedResponse
    {
        $organization = $request->user()->organizations()->firstOrFail();
        Gate::authorize('view', $export);

        if ($export->organization_id !== $organization->id) {
            abort(404);
        }

        if ($export->status !== ExportStatus::COMPLETED) {
            abort(400, 'Export is not completed yet.');
        }

        if ($export->expires_at && $export->expires_at->isPast()) {
            abort(410, 'Export has expired.');
        }

        if (! Storage::disk('private')->exists($export->file_path)) {
            abort(404, 'File not found.');
        }

        return Storage::disk('private')->download($export->file_path);
    }
}
