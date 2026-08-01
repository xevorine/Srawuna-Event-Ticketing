<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Inertia\Inertia;

class UserController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Users/Index', [
            'users' => User::with('roles')->latest()->paginate(10),
        ]);
    }

    public function toggleOrganizer(Request $request, User $user)
    {
        $organizerRole = \App\Models\Role::where('name', 'organizer')->firstOrFail();

        if ($user->hasRole('organizer')) {
            $user->roles()->detach($organizerRole->id);
        } else {
            $user->roles()->attach($organizerRole->id);
            
            // Ensure they have an organization
            if ($user->organizations()->count() === 0) {
                $organization = \App\Models\Organization::create([
                    'name' => $user->name . ' Organization',
                    'slug' => \Illuminate\Support\Str::slug($user->name . '-' . uniqid()),
                    'email' => $user->email,
                    'status' => 'approved',
                ]);
                $organization->members()->create([
                    'user_id' => $user->id,
                    'member_role' => 'owner',
                    'status' => 'active',
                    'joined_at' => now()
                ]);
            }
        }

        return redirect()->back()->with('success', 'User role updated successfully.');
    }
}
