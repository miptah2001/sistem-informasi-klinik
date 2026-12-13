<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PoliklinikRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $id = $this->route('poliklinik')?->id;

        return [
            'nama' => 'required|string|max:100',
            'deskripsi' => 'nullable|string',
            'kepala_poli_id' => 'nullable|exists:doctors,id',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama poliklinik wajib diisi.',
            'nama.max' => 'Nama poliklinik maksimal 100 karakter.',
        ];
    }
}