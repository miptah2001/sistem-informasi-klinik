<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Medicine extends Model
{
    use HasFactory, softDeletes;

    protected $fillable = [
        'kode', 'nama', 'category_id', 'satuan', 'stok', 'stok_minimum',
        'harga_beli', 'harga_jual', 'expired_date', 'lokasi_rak',
        'deskripsi', 'photo', 'is_active','supplier_id'
    ];

    protected $casts = [
        'harga_beli' => 'decimal:2',
        'harga_jual' => 'decimal:2',
        'expired_date' => 'date',
        'is_active' => 'boolean',
        'stok' => 'integer',
        'stok_minimum' => 'integer',
    ];

    public function category()
    {
        return $this->belongsTo(MedicineCategory::class, 'category_id');
    }
    public function prescriptionItems()
    {
        return $this->hasMany(PrescriptionItem::class);
    }

    public function stockMovements()
{
    return $this->hasMany(StockMovement::class);
}
public function supplier()
{
    return $this->belongsTo(Supplier::class);
}

/**
 * Kurangi stok & catat movement otomatis
 */
public function reduceStock(int $qty, string $keterangan = '', ?int $userId = null): bool
{
    if ($this->stok < $qty) {
        return false;
    }

    $stokSebelum = $this->stok;
    $this->stok -= $qty;
    $this->save();

    StockMovement::create([
        'medicine_id' => $this->id,
        'tipe' => 'out',
        'jumlah' => $qty,
        'stok_sebelum' => $stokSebelum,
        'stok_sesudah' => $this->stok,
        'keterangan' => $keterangan,
        'user_id' => $userId ?? auth()->id(),
    ]);

    return true;
}

/**
 * Tambah stok & catat movement otomatis
 */
public function addStock(int $qty, string $keterangan = '', ?int $userId = null): void
{
    $stokSebelum = $this->stok;
    $this->stok += $qty;
    $this->save();

    StockMovement::create([
        'medicine_id' => $this->id,
        'tipe' => 'in',
        'jumlah' => $qty,
        'stok_sebelum' => $stokSebelum,
        'stok_sesudah' => $this->stok,
        'keterangan' => $keterangan,
        'user_id' => $userId ?? auth()->id(),
    ]);
}

    // ============ ACCESSOR ============
    public function getStokStatusAttribute(): string
    {
        if ($this->stok <= 0) return 'habis';
        if ($this->stok <= $this->stok_minimum) return 'menipis';
        return 'aman';
    }

    public function getStokBadgeAttribute(): string
    {
        return match ($this->stok_status) {
            'habis' => 'danger',
            'menipis' => 'warning',
            default => 'success',
        };
    }
    public function getIsExpiredAttribute(): bool
    {
        return $this->expired_date && $this->expired_date->isPast();
    }

    public function getIsExpiringSoonAttribute(): bool
    {
        return $this->expired_date 
            && !$this->is_expired
            && $this->expired_date->diffInDays(now()) <= 30;
    }
    // ============ SCOPES ============
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    public function scopeStokTersedia($query)
    {
        return $query->where('stok', '>', 0);
    }
    // ============ HELPERS ============
    public static function generateKode(): string
    {
        $last = static::withTrashed()->orderByDesc('id')->first();
        $num = $last ? ((int) preg_replace('/\D/', '', $last->kode)) + 1 : 1;
        return 'OBT' . str_pad((string) $num, 5, '0', STR_PAD_LEFT);
    }
}
