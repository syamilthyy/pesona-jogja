<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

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
        'provinsi_tujuan',
        'subtotal',
        'ongkir',
        'subsidi_ongkir',
        'total',
        'status',
        'payment_token',
        'dibayar_pada',
        'batas_bayar_pada',
        'kurir',
        'no_resi',
        'alasan_batal',
        'dibatalkan_pada',
        'selesai_pada',
    ];

    protected $casts = [
        'subtotal' => 'integer',
        'ongkir' => 'integer',
        'subsidi_ongkir' => 'integer',
        'total' => 'integer',
        'dibayar_pada' => 'datetime',
        'batas_bayar_pada' => 'datetime',
        'dibatalkan_pada' => 'datetime',
        'selesai_pada' => 'datetime',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function items(): HasMany
    {
        return $this->hasMany(OrderItem::class);
    }

    /**
     * Cek apakah pesanan telah melewati batas waktu pembayaran 24 jam.
     */
    public function isExpired(): bool
    {
        return $this->status === 'menunggu_bayar'
            && $this->batas_bayar_pada
            && now()->greaterThan($this->batas_bayar_pada);
    }

    /**
     * Batalkan otomatis pesanan yang kedaluwarsa beserta restock produk.
     */
    public function batalkanJikaKedaluwarsa(): bool
    {
        if ($this->status !== 'menunggu_bayar') {
            return false;
        }

        if ($this->batas_bayar_pada && now()->greaterThan($this->batas_bayar_pada)) {
            return $this->batalkan('Melewati batas waktu pembayaran (1x24 jam)');
        }

        return false;
    }

    /**
     * Batalkan pesanan dan kembalikan stok produk dalam transaksi database.
     */
    public function batalkan(string $alasan): bool
    {
        if (!in_array($this->status, ['menunggu_bayar', 'dikemas'], true)) {
            return false;
        }

        return DB::transaction(function () use ($alasan) {
            $lockedOrder = self::where('id', $this->id)->lockForUpdate()->first();
            if (!$lockedOrder || !in_array($lockedOrder->status, ['menunggu_bayar', 'dikemas'], true)) {
                return false;
            }

            $lockedOrder->update([
                'status' => 'dibatalkan',
                'alasan_batal' => $alasan,
                'dibatalkan_pada' => now(),
            ]);

            // Kembalikan stok untuk setiap produk dalam pesanan
            foreach ($lockedOrder->items as $item) {
                if ($item->product_id) {
                    Product::where('id', $item->product_id)->increment('stok', $item->qty);
                }
            }

            // Sinkronkan objek saat ini
            $this->status = 'dibatalkan';
            $this->alasan_batal = $alasan;
            $this->dibatalkan_pada = now();

            return true;
        });
    }
}
