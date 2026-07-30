<?php

namespace App\Http\Requests;

use App\Models\PlatformSetting;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class UpdatePlatformSettingRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()->can('update', PlatformSetting::class);
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'default_commission_rate_bps' => ['required', 'integer', 'min:0', 'max:10000'],
            'participant_fee_enabled' => ['required', 'boolean'],
            'participant_fee_rate_bps' => ['required_if:participant_fee_enabled,true', 'integer', 'min:0', 'max:10000'],
            'reason' => ['required', 'string', 'min:5'],
        ];
    }
}
