<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class UserAddress extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'label',
        'nama_penerima',
        'telepon',
        'provinsi',
        'kota',
        'kecamatan',
        'kode_pos',
        'alamat_jalan',
        'patokan',
        'is_utama',
    ];

    protected $casts = [
        'is_utama' => 'boolean',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Format alamat gabungan lengkap untuk snapshot pesanan dan tampilan.
     */
    public function getAlamatLengkapAttribute(): string
    {
        $jalan = trim($this->alamat_jalan);
        $patokan = $this->patokan ? " (Patokan: {$this->patokan})" : "";

        return "{$jalan}, Kec. {$this->kecamatan}, {$this->kota}, {$this->provinsi} {$this->kode_pos}{$patokan}";
    }

    /**
     * Atur alamat ini sebagai alamat utama dan nonaktifkan status utama pada alamat lain.
     */
    public function setAsUtama(): void
    {
        self::where('user_id', $this->user_id)
            ->where('id', '!=', $this->id)
            ->update(['is_utama' => false]);

        $this->update(['is_utama' => true]);
    }
}
