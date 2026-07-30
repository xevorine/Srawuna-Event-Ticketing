<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Order;

class TransactionController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Transactions/Index', [
            'orders' => Order::with(['user', 'event'])->latest()->paginate(10)
        ]);
    }
}
