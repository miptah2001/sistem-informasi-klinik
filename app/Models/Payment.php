<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
class Payment extends Model
{
    use HasFactory;

    protected $fillable = [
        'no_invoice', 'registration_id', 'patient_id',
        'subtotal', 'diskon', 'pajak', 'total',
        'metode_bayar', 'status', 'jumlah_bayar', 'kembalian',
        'tanggal_bayar', 'kasir_id', 'catatan',
    ];

    protected $casts = [
        'tanggal_bayar' => 'datetime',
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'pajak' => 'decimal:2',
        'total' => 'decimal:2',
        'jumlah_bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
    ];

    public function registration()
    {
        return $this->belongsTo(Registration::class);
    }
    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }
    public function kasir()
    {
        return $this->belongsTo(User::class, 'kasir_id');
    }

    public function details()
    {
        return $this->hasMany(PaymentDetail::class);
    }
     public function getStatusBadgeAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'warning',
            'paid' => 'success',
            'cancelled' => 'danger',
            default => 'secondary',
        };
    }
     public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'pending' => 'Belum Dibayar',
            'paid' => 'Lunas',
            'cancelled' => 'Dibatalkan',
            default => ucfirst($this->status),
        };
    }

    public function getMetodeLabelAttribute(): string
    {
        return match ($this->metode_bayar) {
            'cash' => 'Tunai',
            'debit' => 'Kartu Debit',
            'qris' => 'QRIS',
            'transfer' => 'Transfer Bank',
            default => '-',
        };
    }
    // ============ HELPERS ============
    public static function generateNoInvoice(): string
    {
        $date = now()->format('Ymd');
        $last = static::whereDate('created_at', today())->orderByDesc('id')->first();
        $num = $last ? ((int) substr($last->no_invoice, -4)) + 1 : 1;
        
        $noInvoice = 'INV' . $date . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
        
        // Safety check
        $attempts = 0;
        while (static::where('no_invoice', $noInvoice)->exists() && $attempts < 100) {
            $num++;
            $noInvoice = 'INV' . $date . str_pad((string) $num, 4, '0', STR_PAD_LEFT);
            $attempts++;
        }
        
        return $noInvoice;
    }

}
