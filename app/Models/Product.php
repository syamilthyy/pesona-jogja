<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Product extends Model
{
    use HasFactory;

    protected $fillable = [
        'umkm_profile_id',
        'category_id',
        'nama',
        'slug',
        'deskripsi',
        'cerita',
        'harga',
        'stok',
        'berat_gram',
        'foto_utama',
        'is_active',
    ];

    protected $casts = [
        'harga' => 'integer',
        'stok' => 'integer',
        'berat_gram' => 'integer',
        'is_active' => 'boolean',
    ];

    public function umkmProfile(): BelongsTo
    {
        return $this->belongsTo(UmkmProfile::class);
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(ProductImage::class)->orderBy('urutan');
    }

    public function cartItems(): HasMany
    {
        return $this->hasMany(CartItem::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function getFotoUrlAttribute(): ?string
    {
        if ($this->foto_utama) {
            $relativePath = 'products/' . $this->foto_utama;
            if (Storage::disk('public')->exists($relativePath) || file_exists(public_path('storage/' . $relativePath))) {
                return asset('storage/' . $relativePath);
            }
        }

        return null;
    }
}
