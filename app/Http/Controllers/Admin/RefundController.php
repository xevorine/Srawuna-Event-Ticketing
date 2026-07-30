<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Refund;
use Illuminate\Http\Request;
use Inertia\Inertia;

class RefundController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Refunds/Index', [
            'refunds' => Refund::with(['order', 'event'])->latest()->paginate(10),
        ]);
    }
}
