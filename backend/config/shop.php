<?php

return [
    // Thông tin in trên hóa đơn
    'store' => [
        'name'    => env('SHOP_NAME', 'SHOPPC-linhkien'),
        'address' => env('SHOP_ADDRESS', 'Số 1, Đường ABC, Quận XYZ, TP. HCM'),
        'phone'   => env('SHOP_PHONE', '028 0000 0000'),
    ],

    // Phí vận chuyển: miễn phí khi tạm tính >= free_shipping_from
    'shipping_fee'       => (int) env('SHOP_SHIPPING_FEE', 30000),
    'free_shipping_from' => (int) env('SHOP_FREE_SHIPPING_FROM', 500000),
];
