<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class ReservationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'schedule_id' => ['required', 'integer', 'exists:schedules,id'],
            'keperluan' => ['required', 'string', 'max:255'],
            'equipment' => ['nullable', 'array'],
            'equipment.*.id' => ['required', 'integer', 'distinct', 'exists:equipment,id'],
            'equipment.*.jumlah' => ['required', 'integer', 'min:1'],
        ];
    }
}
