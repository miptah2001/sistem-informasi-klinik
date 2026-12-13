<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class StockMovement extends Model
{
    use HasFactory;

    protected $fillable = [
        'medicine_id','tipe','jumlah',
        'stok_sebelum','stok_sesudah',
        'keterangan','user_id',
    ];

    public function medicine()
    {
        return $this->belongsTo(Medicine::class);
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function getTipeBadgeAttribute(): string
    {
        return match ($this->tipe) {
            'in' => 'success',
            'out' => 'danger',
            'adjust' => 'warning',
            default => 'secondary',
        };
    }
    public function getTipeLabelAttribute(): string
    {
        return match ($this->tipe) {
            'in' => 'Stok Masuk',
            'out' => 'Stok Keluar',
            'adjust' => 'Penyesuaian',
            default => ucfirst($this->tipe),
        };
    }

    public function getJumlahDisplayAttribute(): string
    {
        return match ($this->tipe) {
            'in' => '+' . $this->jumlah,
            'out' => '-' . $this->jumlah,
            'adjust' => '→ ' . $this->jumlah,
            default => $this->jumlah,
        };
    }
}
