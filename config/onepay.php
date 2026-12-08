<?php

return [
    'payment_url' => env('ONEPAY_PAYMENT_URL', 'https://mtf.onepay.vn/paygate/vpcpay.op'),
    'merchant_id' => env('ONEPAY_MERCHANT_ID', ''),
    'access_code' => env('ONEPAY_ACCESS_CODE', ''),
    'hash_code' => env('ONEPAY_HASH_CODE', ''),
    'currency' => env('ONEPAY_CURRENCY', 'VND'),
    'locale' => env('ONEPAY_LOCALE', 'en'),
    'version' => env('ONEPAY_VERSION', '2'),
    'command' => env('ONEPAY_COMMAND', 'pay'),
    'title' => env('ONEPAY_TITLE', 'VNSAILS Payment'),
    'usd_vnd_rate' => (float) env('ONEPAY_USD_VND_RATE', 25000),
    'return_url' => env('ONEPAY_RETURN_URL', env('APP_URL').'/api/payments/onepay/return'),
    'again_link' => env('ONEPAY_AGAIN_LINK', env('FRONTEND_URL', 'http://localhost:3000')),
    'frontend_result_url' => env('ONEPAY_FRONTEND_RESULT_URL', env('FRONTEND_URL', 'http://localhost:3000').'/booking/result'),
];
