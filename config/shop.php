<?php

return [
    // PIN halaman admin (bisa diganti lewat ADMIN_PIN di .env)
    'admin_pin' => env('ADMIN_PIN', '123456'),

    // Biaya kemasan = persentase dari subtotal (berlaku untuk dine in dan take away)
    'packaging_rate' => 0.025,

    // Tambahan biaya kemasan khusus take away (nominal tetap)
    'takeaway_extra' => 5.00,

    // Diskon bawaan untuk order dari customer (D004 = No Discount)
    'default_discount_id' => 'D004',
];
