<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Data Kantor / Toko Chizy Herbal
    |--------------------------------------------------------------------------
    |
    | Ubah nilai di file .env (bukan di sini) supaya alamat dan peta Google Maps
    | menampilkan lokasi asli toko, bukan lokasi acak bawaan template.
    |
    | "maps_query" boleh diisi:
    |   - Alamat lengkap  : "Jl. Pendidikan No. 1, Gerung, Lombok Barat"
    |   - Koordinat (akurat) : "-8.712345,116.123456"
    |
    */

    'kantor_1' => [
        'nama'       => env('TOKO1_NAMA', 'Lombok Barat'),
        'alamat'     => env('TOKO1_ALAMAT', 'Jl. Pendidikan No. 1, Gerung, Lombok Barat'),
        'maps_query' => env('TOKO1_MAPS', 'Gerung, Lombok Barat, Nusa Tenggara Barat'),
        'telepon'    => env('TOKO1_TELEPON', '081234567890'),
    ],

    'kantor_2' => [
        'nama'       => env('TOKO2_NAMA', 'Lombok Tengah'),
        'alamat'     => env('TOKO2_ALAMAT', 'Jl. Pendidikan No. 2, Praya, Lombok Tengah'),
        'maps_query' => env('TOKO2_MAPS', 'Praya, Lombok Tengah, Nusa Tenggara Barat'),
        'telepon'    => env('TOKO2_TELEPON', '081234567890'),
    ],

    // Level zoom peta (1 = dunia, 20 = sangat dekat)
    'maps_zoom' => env('MAPS_ZOOM', 16),

];
