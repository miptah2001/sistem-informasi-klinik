<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PatientRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $id = $this->route('patient')?->id;

        return [
            'nik' => [
                'required', 'digits:16',
                Rule::unique('patients', 'nik')->ignore($id),
            ],
            'nama_lengkap' => 'required|string|max:100',
            'tempat_lahir' => 'required|string|max:50',
            'tanggal_lahir' => 'required|date|before:today',
            'jenis_kelamin' => 'required|in:L,P',
            'golongan_darah' => 'required|in:A,B,AB,O,-',
            'alamat' => 'required|string',
            'no_telp' => 'required|string|max:20',
            'email' => 'nullable|email|max:100',
            'pekerjaan' => 'nullable|string|max:50',
            'agama' => 'nullable|string|max:20',
            'status_pernikahan' => 'nullable|in:belum_menikah,menikah,cerai',
            'nama_penanggung_jawab' => 'nullable|string|max:100',
            'no_telp_penanggung_jawab' => 'nullable|string|max:20',
            'alergi' => 'nullable|string',
            'riwayat_penyakit' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
        ];
    }

    public function messages(): array
    {
        return [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus 16 digit angka.',
            'nik.unique' => 'NIK sudah terdaftar di sistem.',
            'nama_lengkap.required' => 'Nama lengkap wajib diisi.',
            'tempat_lahir.required' => 'Tempat lahir wajib diisi.',
            'tanggal_lahir.required' => 'Tanggal lahir wajib diisi.',
            'tanggal_lahir.before' => 'Tanggal lahir harus sebelum hari ini.',
            'jenis_kelamin.required' => 'Jenis kelamin wajib dipilih.',
            'golongan_darah.required' => 'Golongan darah wajib dipilih.',
            'alamat.required' => 'Alamat wajib diisi.',
            'no_telp.required' => 'Nomor telepon wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.mimes' => 'Foto harus format JPG, JPEG, atau PNG.',
            'photo.max' => 'Foto maksimal 2MB.',
        ];
    }
}