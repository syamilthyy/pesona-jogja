<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Tabel Buku Alamat Pengguna (Pembeli)
        Schema::create('user_addresses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('label')->default('Rumah');
            $table->string('nama_penerima');
            $table->string('telepon');
            $table->string('provinsi');
            $table->string('kota');
            $table->string('kecamatan');
            $table->string('kode_pos', 10);
            $table->text('alamat_jalan');
            $table->string('patokan')->nullable();
            $table->boolean('is_utama')->default(false);
            $table->timestamps();
        });

        // Penambahan Kolom Siklus Transaksi, QRIS, & Pengiriman pada Orders
        Schema::table('orders', function (Blueprint $table) {
            $table->string('provinsi_tujuan')->nullable()->after('zona_kirim');
            $table->string('payment_token', 64)->nullable()->unique()->after('status');
            $table->timestamp('batas_bayar_pada')->nullable()->after('dibayar_pada');
            $table->string('kurir')->nullable()->after('batas_bayar_pada');
            $table->string('no_resi')->nullable()->after('kurir');
            $table->string('alasan_batal')->nullable()->after('no_resi');
            $table->timestamp('dibatalkan_pada')->nullable()->after('alasan_batal');
            $table->timestamp('selesai_pada')->nullable()->after('dibatalkan_pada');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn([
                'provinsi_tujuan',
                'payment_token',
                'batas_bayar_pada',
                'kurir',
                'no_resi',
                'alasan_batal',
                'dibatalkan_pada',
                'selesai_pada',
            ]);
        });

        Schema::dropIfExists('user_addresses');
    }
};
