<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Event;

class EventController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Events/Index', [
            'events' => Event::with('organization')->latest()->paginate(10)
        ]);
    }
}
