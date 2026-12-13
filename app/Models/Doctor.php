<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Doctor extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'poliklinik_id', 'sip_number', 'spesialisasi',
        'jadwal_praktik', 'biaya_konsultasi', 'bio', 'photo', 'is_active',
    ];

    protected $casts = [
        'jadwal_praktik' => 'array',
        'biaya_konsultasi' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function poliklinik()
    {
        return $this->belongsTo(Poliklinik::class);
    }

    public function getNameAttribute(): string
    {
        return $this->user->name ?? '-';
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->name) . '&background=3b82f6&color=fff&size=128';
    }

    public function jadwal()
{
    return $this->hasMany(JadwalDokter::class, 'doctor_id');
}

public function registrations()
{
    return $this->hasMany(Registration::class, 'doctor_id');
}
public function medicalRecords()
{
    return $this->hasMany(MedicalRecord::class);
}
}