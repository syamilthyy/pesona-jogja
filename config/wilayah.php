<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Data Referensi 38 Provinsi Indonesia & Pemetaan Zona Logistik
    |--------------------------------------------------------------------------
    |
    | Setiap provinsi dipetakan ke kunci zona yang didefinisikan pada
    | config('daerah.zona') guna kalkulasi otomatis ongkir dan subsidi Pemda.
    |
    */
    'provinsi' => [
        // --- Zona: Pulau Jawa ---
        'DI Yogyakarta' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Kota Yogyakarta', 'Kab. Bantul', 'Kab. Sleman', 'Kab. Kulon Progo', 'Kab. Gunungkidul'],
        ],
        'DKI Jakarta' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Jakarta Pusat', 'Jakarta Selatan', 'Jakarta Barat', 'Jakarta Timur', 'Jakarta Utara', 'Kepulauan Seribu'],
        ],
        'Banten' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Kota Tangerang', 'Kota Tangerang Selatan', 'Kota Serang', 'Kota Cilegon', 'Kab. Tangerang', 'Kab. Serang', 'Kab. Lebak', 'Kab. Pandeglang'],
        ],
        'Jawa Barat' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Kota Bandung', 'Kota Bekasi', 'Kota Bogor', 'Kota Depok', 'Kota Cimahi', 'Kota Cirebon', 'Kota Sukabumi', 'Kota Tasikmalaya', 'Kota Banjar', 'Kab. Bandung', 'Kab. Bandung Barat', 'Kab. Bekasi', 'Kab. Bogor', 'Kab. Ciamis', 'Kab. Cianjur', 'Kab. Cirebon', 'Kab. Garut', 'Kab. Indramayu', 'Kab. Karawang', 'Kab. Kuningan', 'Kab. Majalengka', 'Kab. Pangandaran', 'Kab. Purwakarta', 'Kab. Subang', 'Kab. Sukabumi', 'Kab. Sumedang', 'Kab. Tasikmalaya'],
        ],
        'Jawa Tengah' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Kota Semarang', 'Kota Surakarta (Solo)', 'Kota Magelang', 'Kota Pekalongan', 'Kota Salatiga', 'Kota Tegal', 'Kab. Banyumas', 'Kab. Batang', 'Kab. Blora', 'Kab. Boyolali', 'Kab. Brebes', 'Kab. Cilacap', 'Kab. Demak', 'Kab. Grobogan', 'Kab. Jepara', 'Kab. Karanganyar', 'Kab. Kebumen', 'Kab. Kendal', 'Kab. Klaten', 'Kab. Kudus', 'Kab. Magelang', 'Kab. Pati', 'Kab. Pekalongan', 'Kab. Pemalang', 'Kab. Purbalingga', 'Kab. Purworejo', 'Kab. Rembang', 'Kab. Semarang', 'Kab. Sragen', 'Kab. Sukoharjo', 'Kab. Tegal', 'Kab. Temanggung', 'Kab. Wonogiri', 'Kab. Wonosobo'],
        ],
        'Jawa Timur' => [
            'zona' => 'Pulau Jawa',
            'kota' => ['Kota Surabaya', 'Kota Malang', 'Kota Batu', 'Kota Kediri', 'Kota Blitar', 'Kota Madiun', 'Kota Mojokerto', 'Kota Pasuruan', 'Kota Probolinggo', 'Kab. Sidoarjo', 'Kab. Gresik', 'Kab. Banyuwangi', 'Kab. Jember', 'Kab. Malang', 'Kab. Pasuruan', 'Kab. Mojokerto', 'Kab. Lamongan', 'Kab. Bojonegoro', 'Kab. Tuban'],
        ],

        // --- Zona: Sumatera, Kalimantan, Sulawesi ---
        'Aceh' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Banda Aceh', 'Kota Sabang', 'Kota Lhokseumawe', 'Kab. Aceh Besar', 'Kab. Pidie', 'Kab. Aceh Tengah'],
        ],
        'Sumatera Utara' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Medan', 'Kota Binjai', 'Kota Pematangsiantar', 'Kab. Deli Serdang', 'Kab. Karo', 'Kab. Simalungun'],
        ],
        'Sumatera Barat' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Padang', 'Kota Bukittinggi', 'Kota Payakumbuh', 'Kab. Agam', 'Kab. Tanah Datar', 'Kab. Padang Pariaman'],
        ],
        'Riau' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Pekanbaru', 'Kota Dumai', 'Kab. Kampar', 'Kab. Siak', 'Kab. Bengkalis', 'Kab. Pelalawan'],
        ],
        'Kepulauan Riau' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Batam', 'Kota Tanjungpinang', 'Kab. Bintan', 'Kab. Karimun', 'Kab. Natuna'],
        ],
        'Jambi' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Jambi', 'Kota Sungai Penuh', 'Kab. Muaro Jambi', 'Kab. Batanghari', 'Kab. Bungo'],
        ],
        'Sumatera Selatan' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Palembang', 'Kota Prabumulih', 'Kota Lubuklinggau', 'Kab. Ogan Ilir', 'Kab. Banyuasin', 'Kab. Muara Enim'],
        ],
        'Kepulauan Bangka Belitung' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Pangkalpinang', 'Kab. Bangka', 'Kab. Bangka Barat', 'Kab. Belitung', 'Kab. Belitung Timur'],
        ],
        'Bengkulu' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Bengkulu', 'Kab. Bengkulu Utara', 'Kab. Rejang Lebong', 'Kab. Mukomuko'],
        ],
        'Lampung' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Bandar Lampung', 'Kota Metro', 'Kab. Lampung Selatan', 'Kab. Lampung Tengah', 'Kab. Pringsewu'],
        ],
        'Kalimantan Barat' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Pontianak', 'Kota Singkawang', 'Kab. Kubu Raya', 'Kab. Sambas', 'Kab. Ketapang'],
        ],
        'Kalimantan Tengah' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Palangka Raya', 'Kab. Kotawaringin Timur', 'Kab. Kotawaringin Barat', 'Kab. Kapuas'],
        ],
        'Kalimantan Selatan' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Banjarmasin', 'Kota Banjarbaru', 'Kab. Banjar', 'Kab. Barito Kuala', 'Kab. Tanah Bumbu'],
        ],
        'Kalimantan Timur' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Samarinda', 'Kota Balikpapan', 'Kota Bontang', 'Kab. Kutai Kartanegara', 'Kab. Berau', 'Kab. Penajam Paser Utara (IKN)'],
        ],
        'Kalimantan Utara' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Tarakan', 'Kab. Bulungan', 'Kab. Nunukan', 'Kab. Malinau'],
        ],
        'Sulawesi Utara' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Manado', 'Kota Bitung', 'Kota Tomohon', 'Kota Kotamobagu', 'Kab. Minahasa'],
        ],
        'Gorontalo' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Gorontalo', 'Kab. Gorontalo', 'Kab. Bone Bolango', 'Kab. Boalemo'],
        ],
        'Sulawesi Tengah' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Palu', 'Kab. Donggala', 'Kab. Poso', 'Kab. Banggai', 'Kab. Parigi Moutong'],
        ],
        'Sulawesi Barat' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kab. Mamuju', 'Kab. Polewali Mandar', 'Kab. Majene', 'Kab. Pasangkayu'],
        ],
        'Sulawesi Selatan' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Makassar', 'Kota Parepare', 'Kota Palopo', 'Kab. Gowa', 'Kab. Maros', 'Kab. Bone', 'Kab. Tana Toraja'],
        ],
        'Sulawesi Tenggara' => [
            'zona' => 'Sumatera, Kalimantan, Sulawesi',
            'kota' => ['Kota Kendari', 'Kota Baubau', 'Kab. Konawe', 'Kab. Kolaka', 'Kab. Muna', 'Kab. Wakatobi'],
        ],

        // --- Zona: Indonesia Timur ---
        'Bali' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Denpasar', 'Kab. Badung', 'Kab. Gianyar', 'Kab. Tabanan', 'Kab. Buleleng', 'Kab. Klungkung'],
        ],
        'Nusa Tenggara Barat' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Mataram', 'Kota Bima', 'Kab. Lombok Barat', 'Kab. Lombok Tengah', 'Kab. Lombok Timur', 'Kab. Sumbawa'],
        ],
        'Nusa Tenggara Timur' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Kupang', 'Kab. Manggarai Barat (Labuan Bajo)', 'Kab. Flores Timur', 'Kab. Sumba Timur', 'Kab. Alor'],
        ],
        'Maluku' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Ambon', 'Kota Tual', 'Kab. Maluku Tengah', 'Kab. Seram Bagian Barat'],
        ],
        'Maluku Utara' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Ternate', 'Kota Tidore Kepulauan', 'Kab. Halmahera Utara', 'Kab. Halmahera Selatan'],
        ],
        'Papua' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Jayapura', 'Kab. Jayapura', 'Kab. Keerom', 'Kab. Sarmi', 'Kab. Supiori'],
        ],
        'Papua Barat' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kab. Manokwari', 'Kab. Fakfak', 'Kab. Kaimana', 'Kab. Teluk Bintuni'],
        ],
        'Papua Selatan' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kab. Merauke', 'Kab. Boven Digoel', 'Kab. Mappi', 'Kab. Asmat'],
        ],
        'Papua Tengah' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kab. Nabire', 'Kab. Mimika (Timika)', 'Kab. Paniai', 'Kab. Puncak'],
        ],
        'Papua Pegunungan' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kab. Jayawijaya (Wamena)', 'Kab. Lanny Jaya', 'Kab. Tolikara', 'Kab. Yahukimo'],
        ],
        'Papua Barat Daya' => [
            'zona' => 'Indonesia Timur',
            'kota' => ['Kota Sorong', 'Kab. Sorong', 'Kab. Raja Ampat', 'Kab. Maybrat'],
        ],
    ],
];
