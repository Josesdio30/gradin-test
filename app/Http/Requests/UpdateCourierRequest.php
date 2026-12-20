<?php

namespace App\Http\Requests;

use App\Models\Courier;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCourierRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        $courier = $this->route('courier');

        return [
            'code' => ['sometimes', 'required', 'string', 'max:30', Rule::unique('couriers', 'code')->ignore($courier)],
            'name' => ['sometimes', 'required', 'string', 'min:2', 'max:150'],
            'email' => ['sometimes', 'required', 'string', 'email:rfc', 'max:150', Rule::unique('couriers', 'email')->ignore($courier)],
            'phone' => ['sometimes', 'required', 'string', 'regex:/^[0-9+\-\s()]{8,20}$/', Rule::unique('couriers', 'phone')->ignore($courier)],
            'level' => ['sometimes', 'required', 'integer', 'between:'.Courier::LEVEL_MIN.','.Courier::LEVEL_MAX],
            'vehicle_type' => ['sometimes', 'string', Rule::in(Courier::VEHICLE_TYPES)],
            'vehicle_plate' => ['nullable', 'string', 'max:20'],
            'service_area' => ['nullable', 'string', 'max:100'],
            'status' => ['sometimes', 'string', Rule::in(Courier::STATUSES)],
            'registered_at' => ['nullable', 'date'],
        ];
    }
}
