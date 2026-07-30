<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

class PlatformSettingController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Settings/Index', [
            'settings' => PlatformSetting::all(),
        ]);
    }
}
