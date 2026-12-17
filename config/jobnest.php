<?php

return [
    'brand_name' => env('APP_NAME', 'JobNest'),

    'support' => [
        'hotline'         => env('SUPPORT_HOTLINE', '1900 1234'),
        'hotline_href'    => env('SUPPORT_HOTLINE_HREF', '19001234'),
        'email'           => env('SUPPORT_EMAIL', 'support@jobnest.vn'),
        'working_hours'   => env('SUPPORT_WORKING_HOURS', '8:00 – 17:30, Thứ 2 – Thứ 7'),
        'response_time'   => env('SUPPORT_RESPONSE_TIME', 'trong vòng 2 giờ làm việc'),
        'address'         => env('SUPPORT_ADDRESS', 'TP. Hồ Chí Minh, Việt Nam'),
        'zalo_url'        => env('SUPPORT_ZALO_URL', '#'),
    ],
];