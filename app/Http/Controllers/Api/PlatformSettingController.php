<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdatePlatformSettingRequest;
use App\Models\PlatformSetting;
use Illuminate\Http\JsonResponse;
use Illuminate\Support\Facades\Gate;

class PlatformSettingController extends Controller
{
    public function show(): JsonResponse
    {
        Gate::authorize('view', PlatformSetting::class);

        $settings = PlatformSetting::current();

        return response()->json([
            'data' => $settings,
        ]);
    }

    public function update(UpdatePlatformSettingRequest $request): JsonResponse
    {
        $settings = PlatformSetting::current();

        $settings->fill($request->validated());
        $settings->updated_by = $request->user()->id;
        $settings->save();

        // In a real app we might log the $request->validated()['reason'] to an audit log

        return response()->json([
            'message' => 'Platform settings updated successfully',
            'data' => $settings,
        ]);
    }
}
