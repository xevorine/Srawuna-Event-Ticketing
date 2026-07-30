<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Inertia\Inertia;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Categories/Index', [
            'categories' => Category::latest()->paginate(10)
        ]);
    }
}
