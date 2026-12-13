<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MedicalRecord extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id', 'patient_id', 'doctor_id',
        'keluhan_utama', 'riwayat_penyakit',
        'tekanan_darah', 'suhu', 'berat_badan', 'tinggi_badan',
        'nadi', 'pernapasan',
        'diagnosa', 'icd10_code', 'tindakan', 'catatan_dokter',
    ];

    protected $casts = [
        'suhu' => 'decimal:1',
        'berat_badan' => 'decimal:2',
        'tinggi_badan' => 'decimal:2',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }
    public function prescription()
    {
        return $this->hasOne(Prescription::class);
    }

    public function getImtAttribute(): ?float
    {
        if (!$this->berat_badan || !$this->tinggi_badan) return null;
        $tinggiM = $this->tinggi_badan / 100;
        if ($tinggiM == 0) return null;
        return round($this->berat_badan / ($tinggiM ** 2), 2);
    }
    public function getImtKategoriAttribute(): ?string
    {
        $imt = $this->imt;
        if (!$imt) return null;
        return match (true) {
            $imt < 18.5 => 'Kurus',
            $imt < 25   => 'Normal',
            $imt < 30   => 'Gemuk',
            default     => 'Obesitas',
        };
    }

}
