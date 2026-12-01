<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Pembayaran QRIS Statis (Chizy Herbal)
    |--------------------------------------------------------------------------
    |
    | Pembayaran dilakukan dengan foto QRIS milik toko. Simpan foto QRIS Anda
    | di folder "public" lalu sesuaikan path di bawah (relatif dari public/).
    |
    */

    'qris_image' => env('QRIS_IMAGE', 'images/qris.png'),

    'qris_merchant' => env('QRIS_MERCHANT_NAME', 'Chizy Herbal'),

    'qris_note' => env('QRIS_NOTE', 'Scan QRIS di atas dengan aplikasi mobile banking / e-wallet apa pun (GoPay, OVO, DANA, ShopeePay, dll).'),

    'admin_whatsapp' => env('ADMIN_WHATSAPP', '6281234567890'),

];
