<?php

namespace App\Console\Commands;

use App\Models\Order;
use Illuminate\Console\Command;

class BatalkanPesananKedaluwarsa extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'pesanan:batalkan-kedaluwarsa';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Batalkan pesanan yang melewati batas waktu bayar 24 jam dan kembalikan stok produk';

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $orders = Order::where('status', 'menunggu_bayar')
            ->whereNotNull('batas_bayar_pada')
            ->where('batas_bayar_pada', '<', now())
            ->get();

        $count = 0;
        foreach ($orders as $order) {
            if ($order->batalkanJikaKedaluwarsa()) {
                $count++;
                $this->info("Pesanan {$order->kode} berhasil dibatalkan dan stok dikembalikan.");
            }
        }

        $this->info("Total {$count} pesanan kedaluwarsa telah diproses.");

        return Command::SUCCESS;
    }
}
