<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Organization;
use Illuminate\Http\Request;
use Inertia\Inertia;

class OrganizerController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Organizers/Index', [
            'organizers' => Organization::with('members.user')->withCount('events')->latest()->get(),
        ]);
    }

    public function verify(Request $request, Organization $organization)
    {
        $validated = $request->validate([
            'action' => 'required|in:approve,reject,suspend',
            'reason' => 'required|string|max:1000',
        ]);

        $statusMap = [
            'approve' => \App\Enums\OrganizationStatus::Approved,
            'reject' => \App\Enums\OrganizationStatus::Rejected,
            'suspend' => \App\Enums\OrganizationStatus::Suspended,
        ];

        $organization->update([
            'status' => $statusMap[$validated['action']],
            'verification_notes' => $validated['reason'],
            'verified_by' => $request->user()->id,
            'verified_at' => now(),
        ]);

        return back()->with('success', 'Status organisasi berhasil diperbarui.');
    }
}
