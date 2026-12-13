<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    protected $fillable = [
        'nama',
        'contact_person',
        'telepon',
        'email',
        'alamat',
    ];

    // Relasi ke Obat (jika Anda jadi menambahkan supplier_id di tabel medicines)
    public function medicines()
    {
        return $this->hasMany(Medicine::class);
    }
}