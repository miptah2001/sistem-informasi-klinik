<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class RegistrationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
            'patient_id' => 'required|exists:patients,id',
            'doctor_id' => 'required|exists:doctors,id',
            'poliklinik_id' => 'required|exists:poliklinik,id',
            'jadwal_id' => 'nullable|exists:jadwal_dokter,id',
            'tanggal_kunjungan' => 'required|date|after_or_equal:today',
            'keluhan' => 'required|string|max:500',
            'jenis_pasien' => 'required|in:umum,bpjs,asuransi',
        ];
    }

    public function messages(): array
    {
        return [
            'patient_id.required' => 'Pasien wajib dipilih.',
            'doctor_id.required' => 'Dokter wajib dipilih.',
            'poliklinik_id.required' => 'Poliklinik wajib dipilih.',
            'tanggal_kunjungan.required' => 'Tanggal kunjungan wajib diisi.',
            'tanggal_kunjungan.after_or_equal' => 'Tanggal kunjungan tidak boleh di masa lalu.',
            'keluhan.required' => 'Keluhan wajib diisi.',
            'jenis_pasien.required' => 'Jenis pasien wajib dipilih.',
        ];
    }
}