<?php

namespace App\Http\Requests;

use App\Models\Event;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;

class StoreTicketTypeRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'description' => ['nullable', 'string', 'max:1000'],
            'price' => ['required', 'integer', 'min:0'],
            'currency' => ['nullable', 'string', 'size:3'],
            'capacity' => ['required', 'integer', 'min:1'],
            'min_per_order' => ['nullable', 'integer', 'min:1'],
            'max_per_order' => ['nullable', 'integer', 'gte:min_per_order'],
            'sales_start_at' => ['required', 'date'],
            'sales_end_at' => [
                'required',
                'date',
                'after:sales_start_at',
                function ($attribute, $value, $fail) {
                    /** @var Event|null $event */
                    $event = $this->route('event');
                    if ($event && $value > $event->starts_at) {
                        $fail('The sales end date cannot be after the event start date.');
                    }
                },
            ],
            'is_active' => ['boolean'],
            'sort_order' => ['integer', 'min:0'],
        ];
    }
}
