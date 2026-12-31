<?php

return [
    'brand_name' => env('APP_NAME', 'JobNest'),
    'employer_brand_name' => env('EMPLOYER_BRAND_NAME', 'Tuyendungso1'),

    'support' => [
        'hotline'         => env('SUPPORT_HOTLINE', '1900 1234'),
        'hotline_href'    => env('SUPPORT_HOTLINE_HREF', '19001234'),
        'email'           => env('SUPPORT_EMAIL', 'support@jobnest.vn'),
        'working_hours'   => env('SUPPORT_WORKING_HOURS', '8:00 – 17:30, Thứ 2 – Thứ 7'),
        'response_time'   => env('SUPPORT_RESPONSE_TIME', 'trong vòng 2 giờ làm việc'),
        'address'         => env('SUPPORT_ADDRESS', 'TP. Hồ Chí Minh, Việt Nam'),
        'zalo_url'        => env('SUPPORT_ZALO_URL', '#'),
    ],

    'branches' => [
        [
            'label'   => env('BRANCH_HQ_LABEL', 'Trụ sở chính'),
            'address' => env('BRANCH_HQ_ADDRESS', 'Tòa nhà Viettel Complex, Số 285 Cách Mạng Tháng 8, P. 12, Q. 10, TP. Hồ Chí Minh.'),
        ],
        [
            'label'   => env('BRANCH_HN_LABEL', 'Chi nhánh Hà Nội'),
            'address' => env('BRANCH_HN_ADDRESS', 'Tòa nhà Hapulico Center Building, Số 1 Nguyễn Huy Tưởng, Q. Thanh Xuân, Hà Nội.'),
        ]
    ],
];