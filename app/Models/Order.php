<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Order extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode',
        'user_id',
        'nama_penerima',
        'telepon',
        'alamat',
        'zona_kirim',
        'subtotal',
        'ongkir',
        'subsidi_ongkir',
        'total',
        'status',
        'dibayar_pada',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'ongkir' => 'integer',
        'subsidi_ongkir' => 'integer',
        'total' => 'integer',
        'dibayar_pada' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }
}
