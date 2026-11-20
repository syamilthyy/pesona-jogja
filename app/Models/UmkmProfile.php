<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class UmkmProfile extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'nama_usaha',
        'wilayah',
        'alamat',
        'deskripsi',
        'logo_path',
        'is_curated',
    ];

    protected $casts = [
        'is_curated' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function products(): HasMany
    {
        return $this->hasMany(Product::class);
    }

    public function orderItems(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    public function getLogoUrlAttribute(): ?string
    {
        if ($this->logo_path) {
            $relativePath = 'logos/' . $this->logo_path;
            if (Storage::disk('public')->exists($relativePath) || file_exists(public_path('storage/' . $relativePath))) {
                return asset('storage/' . $relativePath);
            }
        }

        return null;
    }
}
