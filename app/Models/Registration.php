<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Registration extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'no_registrasi', 'patient_id', 'doctor_id', 'poliklinik_id',
        'jadwal_id', 'tanggal_kunjungan', 'keluhan', 'jenis_pasien',
        'status', 'antrian_number',
    ];

    protected $casts = [
        'tanggal_kunjungan' => 'date',
        'antrian_number' => 'integer',
    ];

    // ============ RELASI ============
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctor()
    {
        return $this->belongsTo(Doctor::class);
    }

    public function poliklinik()
    {
        return $this->belongsTo(Poliklinik::class);
    }

    public function jadwal()
    {
        return $this->belongsTo(JadwalDokter::class, 'jadwal_id');
    }

     public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class);
    }

    // ============ SCOPES ============
    public function scopeToday($query)
    {
        return $query->whereDate('tanggal_kunjungan', today());
    }

    public function scopeByStatus($query, string $status)
    {
        return $query->where('status', $status);
    }

    public function scopeByDoctor($query, int $doctorId)
    {
        return $query->where('doctor_id', $doctorId);
    }

    // ============ ACCESSOR ============
    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'warning',
            'dipanggil' => 'info',
            'diperiksa' => 'primary',
            'selesai' => 'success',
            'batal' => 'danger',
            default => 'secondary',
        };
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'menunggu' => 'Menunggu',
            'dipanggil' => 'Dipanggil',
            'diperiksa' => 'Diperiksa',
            'selesai' => 'Selesai',
            'batal' => 'Batal',
            default => ucfirst($this->status),
        };
    }

    // ============ HELPERS ============
    public static function generateNoRegistrasi(): string
    {
        $date = now()->format('Ymd');
        $last = static::withTrashed()
            ->whereDate('created_at', today())
            ->orderByDesc('id')
            ->first();
        $num = $last ? ((int) substr($last->no_registrasi, -4)) + 1 : 1;
        return 'REG' . $date . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }

    public static function generateAntrianNumber(int $doctorId, string $tanggal): int
    {
        return static::where('doctor_id', $doctorId)
            ->whereDate('tanggal_kunjungan', $tanggal)
            ->where('status', '!=', 'batal')
            ->count() + 1;
    }
}