<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class QrisPaymentController extends Controller
{
    /**
     * Tampilkan halaman konfirmasi pembayaran simulasi QRIS di layar HP.
     * Akses publik tanpa perlu login di browser HP.
     */
    public function show(string $kode, string $token): View
    {
        $order = Order::where('kode', $kode)
            ->where('payment_token', $token)
            ->with(['items', 'user'])
            ->firstOrFail();

        // Cek apakah sudah kedaluwarsa melewati batas 24 jam
        $order->batalkanJikaKedaluwarsa();

        return view('qris.bayar', compact('order'));
    }

    /**
     * Eksekusi konfirmasi pembayaran dari layar HP.
     */
    public function bayar(Request $request, string $kode, string $token): View|RedirectResponse
    {
        $order = Order::where('kode', $kode)
            ->where('payment_token', $token)
            ->firstOrFail();

        // Cek kedaluwarsa sebelum bayar
        if ($order->batalkanJikaKedaluwarsa()) {
            return redirect()->route('qris.bayar', ['kode' => $kode, 'token' => $token])
                ->with('error', 'Waktu pembayaran telah melewati batas 24 jam.');
        }

        if ($order->status !== 'menunggu_bayar') {
            return redirect()->route('qris.bayar', ['kode' => $kode, 'token' => $token]);
        }

        // Tandai pesanan telah lunas / dikemas
        $order->update([
            'status' => 'dikemas',
            'dibayar_pada' => now(),
        ]);

        return view('qris.sukses', compact('order'));
    }
}
