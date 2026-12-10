<?php

return [
    'bank' => [
        'bank_id'      => env('BILLING_BANK_ID', 'MB'), // Mã ngân hàng chuẩn VietQR: MB, VCB, TCB, ACB, BIDV...
        'bank_name'    => env('BILLING_BANK_NAME', 'Ngân hàng TMCP Quân Đội (MB Bank)'),
        'account_no'   => env('BILLING_ACCOUNT_NO', '0123456789'),
        'account_name' => env('BILLING_ACCOUNT_NAME', 'CONG TY CO PHAN JOBNEST'),
    ],
    'ewallet' => [
        'momo_phone' => env('BILLING_MOMO_PHONE', '0901234567'),
        'momo_name'  => env('BILLING_MOMO_NAME', 'JOBNEST TUYEN DUNG'),
    ],
    'support' => [
        'hotline'       => env('BILLING_SUPPORT_HOTLINE', '1900 1234'),
        'zalo_phone'    => env('BILLING_SUPPORT_ZALO', '0901234567'),
        'zalo_url'      => env('BILLING_SUPPORT_ZALO_URL', 'https://zalo.me/0901234567'),
        'email'         => env('BILLING_SUPPORT_EMAIL', 'support@jobnest.vn'),
        'working_hours' => '08:00 - 18:00 (Thứ 2 - Thứ 7)',
    ],
];