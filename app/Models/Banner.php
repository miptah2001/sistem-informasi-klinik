<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Banner extends Model
{
    use HasFactory;

    protected $fillable = [
        'judul','deskripsi','gambat','link','urutan','is_active'
    ];

    protected $casts = ['is_active','boolean'];

    public function getGambarUrlAttribute(): string
    {
        return $this->gambar
            ? asset('storage/' . $this->gambar)
            : 'https://via.placeholder.com/1600x600/3b82f6/ffffff?text=' . urlencode($this->judul);
    }

    public function scopeActive($query)
    {
        return $query->where('is_active', true)->orderBy('urutan');
    }
}
