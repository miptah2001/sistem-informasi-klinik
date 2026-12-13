<?php

namespace App\Models;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Patient extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'user_id', 'no_rm', 'nik', 'nama_lengkap', 'tempat_lahir',
        'tanggal_lahir', 'jenis_kelamin', 'golongan_darah', 'alamat',
        'no_telp', 'email', 'pekerjaan', 'agama', 'status_pernikahan',
        'nama_penanggung_jawab', 'no_telp_penanggung_jawab',
        'alergi', 'riwayat_penyakit', 'photo',
    ];

    protected $casts = [
        'tanggal_lahir' => 'date',
    ];

    // ============ RELASI ============
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class);
    }
    public function payments()
{
    return $this->hasMany(Payment::class);
}

    // ============ ACCESSOR ============
    public function getUmurAttribute(): int
    {
        return $this->tanggal_lahir ? $this->tanggal_lahir->age : 0;
    }

    public function getJenisKelaminTextAttribute(): string
    {
        return $this->jenis_kelamin === 'L' ? 'Laki-laki' : 'Perempuan';
    }
    public function medicalRecords()
{
    return $this->hasMany(MedicalRecord::class);
}

    public function getStatusPernikahanTextAttribute(): string
    {
        return match ($this->status_pernikahan) {
            'menikah' => 'Menikah',
            'cerai' => 'Cerai',
            default => 'Belum Menikah',
        };
    }

    public function getPhotoUrlAttribute(): string
    {
        return $this->photo
            ? asset('storage/' . $this->photo)
            : 'https://ui-avatars.com/api/?name=' . urlencode($this->nama_lengkap)
              . '&background=3b82f6&color=fff&size=128';
    }

    // ============ HELPERS ============
    public static function generateNoRm(): string
    {
        $last = static::withTrashed()->orderByDesc('id')->first();
        $num = $last ? ((int) preg_replace('/\D/', '', $last->no_rm)) + 1 : 1;
        return 'RM' . str_pad($num, 6, '0', STR_PAD_LEFT);
    }

    // ============ SCOPES ============
    public function scopeSearch($query, string $keyword)
    {
        return $query->where(function ($q) use ($keyword) {
            $q->where('nama_lengkap', 'like', "%{$keyword}%")
              ->orWhere('no_rm', 'like', "%{$keyword}%")
              ->orWhere('nik', 'like', "%{$keyword}%")
              ->orWhere('no_telp', 'like', "%{$keyword}%");
        });
    }
}