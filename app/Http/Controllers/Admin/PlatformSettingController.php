<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PlatformSetting;
use Illuminate\Http\Request;
use Inertia\Inertia;

use App\Models\AuditLog;

class PlatformSettingController extends Controller
{
    public function index(Request $request)
    {
        return Inertia::render('Admin/Settings/Index', [
            'settings' => PlatformSetting::current() ?? new PlatformSetting([
                'default_commission_rate_bps' => 500,
                'participant_fee_enabled' => false,
                'participant_fee_rate_bps' => 0,
            ]),
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'default_commission_rate_bps' => 'required|integer|min:0|max:10000',
            'participant_fee_enabled' => 'required|boolean',
            'participant_fee_rate_bps' => 'required_if:participant_fee_enabled,true|integer|min:0|max:10000',
            'reason' => 'required|string|max:255',
        ]);

        $settings = PlatformSetting::current();
        if (!$settings) {
            $settings = new PlatformSetting();
            $settings->id = 1;
        }

        $oldValues = $settings->toArray();

        $settings->default_commission_rate_bps = $validated['default_commission_rate_bps'];
        $settings->participant_fee_enabled = $validated['participant_fee_enabled'];
        $settings->participant_fee_rate_bps = $validated['participant_fee_enabled'] ? $validated['participant_fee_rate_bps'] : 0;
        $settings->updated_by = $request->user()->id;
        $settings->save();

        AuditLog::create([
            'user_id' => $request->user()->id,
            'action' => 'platform_settings.updated',
            'subject_type' => PlatformSetting::class,
            'subject_id' => $settings->id,
            'reason' => $validated['reason'],
            'old_values' => $oldValues,
            'new_values' => $settings->toArray(),
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent(),
        ]);

        return redirect()->back()->with('success', 'Platform settings updated successfully.');
    }
}
