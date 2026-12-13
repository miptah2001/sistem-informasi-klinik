<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Prescription extends Model
{
    use HasFactory;

    protected $fillable = ['medical_record_id', 'kode_resep', 'status', 'catatan'];

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }

    public function items()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function getTotalAttribute(): float
    {
        return (float) $this->items->sum('subtotal');
    }

    public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'disiapkan' => 'info',
            'selesai' => 'success',
            'diambil' => 'primary',
            default => 'secondary',
        };
    }

    public static function generateKode(): string
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())->orderByDesc('id')->first();
        $num = $last ? ((int) substr($last->kode_resep, -4)) + 1 : 1;
        return 'RSP' . $date . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
    }
}