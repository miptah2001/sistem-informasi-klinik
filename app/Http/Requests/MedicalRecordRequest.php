<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class MedicalRecordRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        return [
        'keluhan_utama' => 'nullable|string',  
        'riwayat_penyakit' => 'nullable|string',
        'tekanan_darah' => 'nullable|string',
        'suhu' => 'nullable|numeric',
        'nadi' => 'nullable|integer',
        'berat_badan' => 'nullable|numeric',
        'tinggi_badan' => 'nullable|numeric',
        'pernapasan' => 'nullable|integer',
        'diagnosa' => 'nullable|string',       
        'icd10_code' => 'nullable|string',
        'tindakan' => 'nullable|string',
        'catatan_dokter' => 'nullable|string',
        ];
    }

    public function messages(): array
    {
        return [
            'keluhan_utama.required' => 'Keluhan utama wajib diisi.',
            'diagnosa.required' => 'Diagnosa wajib diisi.',
            'suhu.between' => 'Suhu harus antara 30-45°C.',
            'berat_badan.between' => 'Berat badan tidak valid.',
            'nadi.between' => 'Nadi harus antara 20-250 bpm.',
        ];
    }
}