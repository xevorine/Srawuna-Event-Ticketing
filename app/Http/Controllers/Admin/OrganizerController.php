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
            'organizers' => Organization::with('members.user')->latest()->paginate(10),
        ]);
    }
}
