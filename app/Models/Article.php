<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Str;

class Article extends Model
{
    use HasFactory, SoftDeletes;

    protected $fillable = [
        'judul', 'slug', 'ringkasan', 'konten', 'thumbnail',
        'kategori', 'author_id', 'status', 'published_at', 'views',
    ];

    protected $casts = [
        'published_at' => 'datetime',
    ];

    public function author()
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    public function scopePublished($query)
    {
        return $query->where('status', 'published')
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    public function getThumbnailUrlAttribute(): string
{
    return $this->thumbnail
        ? asset('storage/' . $this->thumbnail)
        : 'https://via.placeholder.com/800x500/00BFA6/ffffff?text=' . urlencode($this->judul);
}

    public function getRouteKeyName()
    {
        return 'slug';
    }

    // Auto-generate slug
    protected static function boot()
    {
        parent::boot();
        static::creating(function ($article) {
            if (empty($article->slug)) {
                $article->slug = Str::slug($article->judul);
            }
        });
    }

    public function incrementViews(): void
    {
        $this->increment('views');
    }
}