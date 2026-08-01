<?php

namespace App\Http\Controllers\Organizer;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Inertia\Inertia;

class SettingsController extends Controller
{
    public function index(Request $request)
    {
        $organization = $request->user()->organizations()->firstOrFail();

        return Inertia::render('Organizer/Settings', [
            'organization' => $organization->only(['name', 'slug', 'legal_name', 'email', 'phone']),
        ]);
    }

    public function update(Request $request)
    {
        $organization = $request->user()->organizations()->firstOrFail();

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:160'],
            'slug' => ['required', 'string', 'max:180', Rule::unique('organizations')->ignore($organization->id)],
            'legal_name' => ['nullable', 'string', 'max:200'],
            'email' => ['required', 'string', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
        ]);

        $organization->update($validated);

        return back()->with('success', 'Pengaturan organisasi berhasil diperbarui.');
    }
}
