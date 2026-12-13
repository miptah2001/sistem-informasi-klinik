<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class DoctorRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $doctor = $this->route('doctor');
        $doctorId = $doctor?->id;

        return [
            'name' => 'required|string|max:100',
            'email' => [
                'required', 'email',
                Rule::unique('users', 'email')->ignore($doctor?->user_id),
            ],
            'password' => $doctor ? 'nullable|string|min:6' : 'required|string|min:6',
            'phone' => 'nullable|string|max:20',
            'sip_number' => [
                'required', 'string', 'max:50',
                Rule::unique('doctors', 'sip_number')->ignore($doctorId),
            ],
            'poliklinik_id' => 'required|exists:poliklinik,id',
            'spesialisasi' => 'required|string|max:100',
            'biaya_konsultasi' => 'required|numeric|min:0',
            'bio' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'Nama dokter wajib diisi.',
            'email.required' => 'Email dokter wajib diisi.',
            'email.unique' => 'Email sudah digunakan.',
            'password.required' => 'Password wajib diisi.',
            'password.min' => 'Password minimal 6 karakter.',
            'sip_number.required' => 'Nomor SIP wajib diisi.',
            'sip_number.unique' => 'Nomor SIP sudah terdaftar.',
            'poliklinik_id.required' => 'Poliklinik wajib dipilih.',
            'poliklinik_id.exists' => 'Poliklinik tidak ditemukan.',
            'spesialisasi.required' => 'Spesialisasi wajib diisi.',
            'biaya_konsultasi.required' => 'Biaya konsultasi wajib diisi.',
            'biaya_konsultasi.numeric' => 'Biaya konsultasi harus berupa angka.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus format JPG, JPEG, atau PNG.',
            'photo.max' => 'Foto maksimal 2MB.',
        ];
    }
}