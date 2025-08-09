<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This option controls the default payment gateway that will be used
    | when no specific gateway is specified.
    |
    */
    'default_gateway' => env('MONEY_PORT_DEFAULT_GATEWAY', 'zarinpal'),

    /*
    |--------------------------------------------------------------------------
    | Payment Gateways Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the payment gateways for your application.
    | Each gateway has its own configuration options.
    |
    */
    'gateways' => [
        'zarinpal' => [
            'merchant_id' => env('ZARINPAL_MERCHANT_ID'),
            'base_url' => env('ZARINPAL_BASE_URL', 'https://api.zarinpal.com'),
            'headers' => [
                'Content-Type' => 'application/json',
                'Accept' => 'application/json',
            ],
        ],

        'mellat' => [
            'terminal_id' => env('MELLAT_TERMINAL_ID'),
            'username' => env('MELLAT_USERNAME'),
            'password' => env('MELLAT_PASSWORD'),
            'base_url' => env('MELLAT_BASE_URL', 'https://bpm.shaparak.ir'),
            'payment_url' => env('MELLAT_PAYMENT_URL', 'https://bpm.shaparak.ir/pgwchannel/startpay.mellat'),
            'headers' => [
                'Content-Type' => 'text/xml; charset=utf-8',
                'SOAPAction' => '',
            ],
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Configure logging for payment operations. You can enable/disable
    | logging and set the log level.
    |
    */
    'logging' => [
        'enabled' => env('MONEY_PORT_LOGGING_ENABLED', true),
        'level' => env('MONEY_PORT_LOG_LEVEL', 'info'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Timeout Configuration
    |--------------------------------------------------------------------------
    |
    | Set timeout values for HTTP requests to payment gateways.
    |
    */
    'timeout' => [
        'request' => env('MONEY_PORT_REQUEST_TIMEOUT', 30),
        'connection' => env('MONEY_PORT_CONNECTION_TIMEOUT', 10),
    ],
];
