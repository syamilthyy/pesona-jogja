<?php

namespace App\Services;

class WilayahService
{
    /**
     * Ambil seluruh daftar nama 38 provinsi di Indonesia.
     */
    public static function getProvinsiList(): array
    {
        return array_keys(config('wilayah.provinsi', []));
    }

    /**
     * Ambil daftar kota/kabupaten berdasarkan nama provinsi.
     */
    public static function getKotaByProvinsi(?string $provinsi): array
    {
        if (!$provinsi) {
            return [];
        }

        return config("wilayah.provinsi.{$provinsi}.kota", []);
    }

    /**
     * Deteksi zona logistik berdasarkan nama provinsi tujuan.
     */
    public static function getZonaByProvinsi(?string $provinsi): string
    {
        if (!$provinsi) {
            return 'Pulau Jawa';
        }

        // Cek langsung pada config wilayah
        $zona = config("wilayah.provinsi.{$provinsi}.zona");
        if ($zona) {
            return $zona;
        }

        // Pencarian case-insensitive jika ada perbedaan format penulisan
        $semuaProvinsi = config('wilayah.provinsi', []);
        foreach ($semuaProvinsi as $namaProv => $detail) {
            if (strcasecmp($namaProv, $provinsi) === 0) {
                return $detail['zona'];
            }
        }

        // Fallback default
        return 'Pulau Jawa';
    }

    /**
     * Hitung rincian ongkos kirim dan subsidi Pemda berdasarkan provinsi tujuan.
     */
    public static function hitungBiayaKirim(?string $provinsi): array
    {
        $zona = self::getZonaByProvinsi($provinsi);
        $tarifZona = config("daerah.zona.{$zona}", 20000);
        $subsidiPersen = config('daerah.subsidi_persen', 50);

        $subsidi = (int) round(($tarifZona * $subsidiPersen) / 100);
        $ongkirBersih = $tarifZona - $subsidi;

        return [
            'zona' => $zona,
            'ongkir' => $tarifZona,
            'subsidi' => $subsidi,
            'ongkir_bersih' => $ongkirBersih,
            'subsidi_persen' => $subsidiPersen,
        ];
    }
}
