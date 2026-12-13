<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;


class JadwalDokter extends Model
{
    use HasFactory;

    protected $table = 'jadwal_dokter';

    protected $fillable = [
        'doctor_id',
        'poliklinik_id',
        'hari',
        'jam_mulai',
        'jam_selesai',
        'kuota',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'kuota' => 'integer',
    ];

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function poliklinik()
    {
        return $this->belongsTo(Poliklinik::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class,'jadwal_id');
    }

    //// Accessor: label hari dengan kapital

    public function getHariLabelAttribute(): string
    {
        return ucfirst($this->hari);
    }

    public function getJamAttribute(): string
    {
        return substr($this->jam_mulai, 0, 5) . ' - ' . substr($this->jam_selesai, 0, 5);
    }
}
