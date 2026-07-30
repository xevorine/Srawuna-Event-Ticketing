<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Inertia\Inertia;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Transactions/Index', [
            'orders' => Order::with(['user', 'event'])->latest()->paginate(10),
        ]);
    }
}
