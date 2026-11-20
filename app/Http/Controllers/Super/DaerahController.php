<?php

namespace App\Http\Controllers\Super;

use App\Http\Controllers\Controller;
use Illuminate\View\View;

class DaerahController extends Controller
{
    /**
     * Tampilkan daftar daerah mitra (statis) untuk presentasi arsitektur multi-daerah.
     */
    public function index(): View
    {
        $daerahMitra = [
            [
                'kode' => 'DIY',
                'nama' => config('daerah.daerah', 'Daerah Istimewa Yogyakarta'),
                'nama_platform' => config('daerah.nama_platform', 'Pesona Jogja'),
                'status' => 'Aktif (Instansi Percontohan)',
                'is_active' => true,
                'dinas' => config('daerah.dinas', 'Dinas Koperasi dan UMKM DIY'),
                'sponsor' => config('daerah.sponsor', 'Bank Pembangunan Daerah DIY'),
                'subsidi_ongkir' => config('daerah.subsidi_persen', 50) . '% Ditanggung Pemda & Bank Mitra',
                'cakupan_wilayah' => 'Kota Yogyakarta, Kab. Bantul, Kab. Sleman, Kab. Kulon Progo, Kab. Gunungkidul',
                'catatan' => 'Implementasi langsung yang sedang berjalan dan terhubung dengan basis data UMKM terkurasi saat ini.',
            ],
            [
                'kode' => 'JPR',
                'nama' => 'Kabupaten Jepara',
                'nama_platform' => 'Pesona Jepara',
                'status' => 'Tahap Persiapan (Pipeline Kemitraan)',
                'is_active' => false,
                'dinas' => 'Dinas Koperasi, UKM, Tenaga Kerja dan Transmigrasi Kab. Jepara',
                'sponsor' => 'Bank Jateng Cabang Jepara',
                'subsidi_ongkir' => 'Rencana 40% Subsidi Logistik Produk Ukir & Mebel',
                'cakupan_wilayah' => 'Kec. Tahunan, Jepara, Mlonggo, Batealit, dkk.',
                'catatan' => 'Rencana ekspansi kemitraan untuk sentra industri mebel dan ukir kayu khas Jepara.',
            ],
            [
                'kode' => 'PKL',
                'nama' => 'Kota Pekalongan',
                'nama_platform' => 'Pesona Pekalongan',
                'status' => 'Tahap Persiapan (Pipeline Kemitraan)',
                'is_active' => false,
                'dinas' => 'Dinas Perdagangan, Koperasi dan UKM Kota Pekalongan',
                'sponsor' => 'Bank Jateng Cabang Pekalongan',
                'subsidi_ongkir' => 'Rencana 50% Subsidi Logistik Batik Pesisir',
                'cakupan_wilayah' => 'Pekalongan Barat, Pekalongan Timur, Pekalongan Utara, Pekalongan Selatan',
                'catatan' => 'Rencana ekspansi sentra kerajinan batik pesisiran dan kuliner khas Kota Kreatif Dunia.',
            ],
        ];

        return view('super.daerah.index', compact('daerahMitra'));
    }
}
