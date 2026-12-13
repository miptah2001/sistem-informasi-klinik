<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class MedicineRequest extends FormRequest
{
    public function authorize(): bool
    {
        return auth()->check();
    }

    public function rules(): array
    {
        $id = $this->route('medicine')?->id;

        return [
            'nama' => 'required|string|max:150',
            'category_id' => 'required|exists:medicine_categories,id',
            'satuan' => 'required|string|max:30',
            'stok' => 'required|integer|min:0',
            'stok_minimum' => 'required|integer|min:0',
            'harga_beli' => 'required|numeric|min:0',
            'harga_jual' => 'required|numeric|min:0',
            'expired_date' => 'nullable|date',
            'lokasi_rak' => 'nullable|string|max:50',
            'deskripsi' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpg,jpeg,png|max:2048',
            'is_active' => 'nullable|boolean',
        ];
    }

    public function messages(): array
    {
        return [
            'nama.required' => 'Nama obat wajib diisi.',
            'category_id.required' => 'Kategori wajib dipilih.',
            'satuan.required' => 'Satuan wajib diisi.',
            'stok.required' => 'Stok wajib diisi.',
            'harga_jual.required' => 'Harga jual wajib diisi.',
            'expired_date.date' => 'Format tanggal expired tidak valid.',
            'photo.image' => 'Foto harus berupa gambar.',
            'photo.max' => 'Foto maksimal 2MB.',
        ];
    }
}