<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaboratoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true; // otorisasi ditegakkan oleh middleware role:admin
    }

    public function rules(): array
    {
        $id = $this->route('laboratory')?->id;

        return [
            'kode' => ['required', 'string', 'max:20', Rule::unique('laboratories', 'kode')->ignore($id)],
            'nama' => ['required', 'string', 'max:150'],
            'lokasi' => ['required', 'string', 'max:150'],
            'kapasitas' => ['required', 'integer', 'min:1', 'max:500'],
            'deskripsi' => ['nullable', 'string'],
        ];
    }
}
