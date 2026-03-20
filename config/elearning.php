<?php

return [
    'revenue' => [
        'professor_share' => env('PROFESSOR_SHARE', 0.75),
        'platform_share'  => env('PLATFORM_SHARE', 0.25),
    ],
    'download' => [
        'max_attempts'   => env('DOWNLOAD_MAX_ATTEMPTS', 3),
        'expire_hours'   => env('DOWNLOAD_EXPIRE_HOURS', 48),
    ],
    'subscription' => [
        'default_price' => 100.00, // MAD
    ],
];
