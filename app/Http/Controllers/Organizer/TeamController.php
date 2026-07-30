<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use App\Models\OrganizationMember;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TeamController extends Controller
{
    public function index(Request $request)
    {
        $organization = $request->user()->organizations()->first();
        
        if (!$organization) {
            abort(403, 'Anda belum memiliki organisasi.');
        }

        $members = OrganizationMember::with('user:id,name,email')
            ->where('organization_id', $organization->id)
            ->get()
            ->map(function ($member) {
                return [
                    'id' => $member->user->id,
                    'name' => $member->user->name,
                    'email' => $member->user->email,
                    'role' => $member->member_role->value,
                    'status' => $member->status->value,
                    'joined_at' => $member->joined_at,
                ];
            });

        return Inertia::render('Organizer/Team/Index', [
            'members' => $members
        ]);
    }
}
