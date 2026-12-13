<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Poliklinik extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'poliklinik';

    protected $fillable = [
        'kode', 'nama', 'deskripsi', 'kepala_poli_id', 'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    public function doctors()
    {
        return $this->hasMany(Doctor::class);
    }

    public function kepalaPoli()
    {
        return $this->belongsTo(Doctor::class, 'kepala_poli_id');
    }

    // Auto-generate kode poliklinik
    public static function generateKode(): string
    {
        $last = static::withTrashed()->orderByDesc('id')->first();
        $num = $last ? ((int) preg_replace('/\D/', '', $last->kode)) + 1 : 1;
        return 'POL' . str_pad($num, 3, '0', STR_PAD_LEFT);
    }
    public function jadwal()
{
    return $this->hasMany(JadwalDokter::class, 'poliklinik_id');
}

public function registrations()
{
    return $this->hasMany(Registration::class, 'poliklinik_id');
}
}