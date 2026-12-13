<?php

return [
    'name'    => env('CLINIC_NAME', 'Klinik Sehat'),
    'phone'   => env('CLINIC_PHONE', '021-1234567'),
    'address' => env('CLINIC_ADDRESS', 'Jl. Kesehatan No. 123, Jakarta'),
    'logo'    => 'images/logo.png',
    
    // Prefix
    'prefix' => [
        'no_rm'         => 'RM',
        'no_registrasi' => 'REG',
        'no_invoice'    => 'INV',
        'kode_resep'    => 'RSP',
    ],
    
    // Antrian
    'queue_polling_ms' => 5000,
    
    // Pajak default (%)
    'tax_default' => 0,
];