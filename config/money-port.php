<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Default Payment Gateway
    |--------------------------------------------------------------------------
    |
    | This value determines the default payment gateway to use when none
    | is specified. Supported options: "zarinpal", "mellat", "parsian",
    | "saman", "pasargad", "idpay", "nextpay", "sepehr", "shaparak", "behpardakht"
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
            'enabled' => env('ZARINPAL_ENABLED', true),
            'merchant_id' => env('ZARINPAL_MERCHANT_ID'),
            'base_url' => env('ZARINPAL_BASE_URL', 'https://www.zarinpal.com/pg'),
            'payment_url' => env('ZARINPAL_PAYMENT_URL', 'https://www.zarinpal.com/pg/StartPay'),
            'sandbox' => env('ZARINPAL_SANDBOX', false),
        ],

        'mellat' => [
            'enabled' => env('MELLAT_ENABLED', false),
            'terminal_id' => env('MELLAT_TERMINAL_ID'),
            'username' => env('MELLAT_USERNAME'),
            'password' => env('MELLAT_PASSWORD'),
            'base_url' => env('MELLAT_BASE_URL', 'https://bpm.shaparak.ir/pgwchannel'),
            'payment_url' => env('MELLAT_PAYMENT_URL', 'https://bpm.shaparak.ir/pgwchannel/startpay.mellat'),
        ],

        'parsian' => [
            'enabled' => env('PARSIAN_ENABLED', false),
            'pin' => env('PARSIAN_PIN'),
            'originator' => env('PARSIAN_ORIGINATOR', ''),
            'base_url' => env('PARSIAN_BASE_URL', 'https://pep.shaparak.ir'),
            'payment_url' => env('PARSIAN_PAYMENT_URL', 'https://pep.shaparak.ir/gateway/default.aspx'),
        ],

        'saman' => [
            'enabled' => env('SAMAN_ENABLED', false),
            'terminal_id' => env('SAMAN_TERMINAL_ID'),
            'secret_key' => env('SAMAN_SECRET_KEY', ''),
            'base_url' => env('SAMAN_BASE_URL', 'https://sep.shaparak.ir'),
            'payment_url' => env('SAMAN_PAYMENT_URL', 'https://sep.shaparak.ir/api/v1/Token'),
        ],

        'pasargad' => [
            'enabled' => env('PASARGAD_ENABLED', false),
            'merchant_code' => env('PASARGAD_MERCHANT_CODE'),
            'terminal_code' => env('PASARGAD_TERMINAL_CODE'),
            'private_key' => env('PASARGAD_PRIVATE_KEY', ''),
            'base_url' => env('PASARGAD_BASE_URL', 'https://pep.shaparak.ir'),
            'payment_url' => env('PASARGAD_PAYMENT_URL', 'https://pep.shaparak.ir/payment.aspx'),
        ],

        'idpay' => [
            'enabled' => env('IDPAY_ENABLED', false),
            'api_key' => env('IDPAY_API_KEY'),
            'merchant_name' => env('IDPAY_MERCHANT_NAME', ''),
            'merchant_phone' => env('IDPAY_MERCHANT_PHONE', ''),
            'merchant_email' => env('IDPAY_MERCHANT_EMAIL', ''),
            'base_url' => env('IDPAY_BASE_URL', 'https://api.idpay.ir/v1.1'),
            'sandbox' => env('IDPAY_SANDBOX', false),
        ],

        'nextpay' => [
            'enabled' => env('NEXTPAY_ENABLED', false),
            'api_key' => env('NEXTPAY_API_KEY'),
            'customer_phone' => env('NEXTPAY_CUSTOMER_PHONE', ''),
            'base_url' => env('NEXTPAY_BASE_URL', 'https://nextpay.org'),
            'sandbox' => env('NEXTPAY_SANDBOX', false),
        ],

        'sepehr' => [
            'enabled' => env('SEPEHR_ENABLED', false),
            'terminal_id' => env('SEPEHR_TERMINAL_ID'),
            'secret_key' => env('SEPEHR_SECRET_KEY', ''),
            'base_url' => env('SEPEHR_BASE_URL', 'https://sep.shaparak.ir'),
            'payment_url' => env('SEPEHR_PAYMENT_URL', 'https://sep.shaparak.ir/api/v1/Token'),
        ],

        'shaparak' => [
            'enabled' => env('SHAPARAK_ENABLED', false),
            'merchant_id' => env('SHAPARAK_MERCHANT_ID'),
            'base_url' => env('SHAPARAK_BASE_URL', 'https://api.shaparak.ir'),
            'sandbox' => env('SHAPARAK_SANDBOX', false),
        ],

        'behpardakht' => [
            'enabled' => env('BEHPARDAKHT_ENABLED', false),
            'username' => env('BEHPARDAKHT_USERNAME'),
            'password' => env('BEHPARDAKHT_PASSWORD'),
            'payer_id' => env('BEHPARDAKHT_PAYER_ID', ''),
            'base_url' => env('BEHPARDAKHT_BASE_URL', 'https://bpm.shaparak.ir'),
            'sandbox' => env('BEHPARDAKHT_SANDBOX', false),
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Logging Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the logging options for payment operations.
    |
    */
    'logging' => [
        'enabled' => env('MONEY_PORT_LOGGING', true),
        'channel' => env('MONEY_PORT_LOG_CHANNEL', 'payment'),
        'level' => env('MONEY_PORT_LOG_LEVEL', 'info'),
    ],

    /*
    |--------------------------------------------------------------------------
    | HTTP Client Configuration
    |--------------------------------------------------------------------------
    |
    | Here you may configure the HTTP client options for API requests.
    |
    */
    'http' => [
        'timeout' => env('MONEY_PORT_TIMEOUT', 30),
        'retry_attempts' => env('MONEY_PORT_RETRY_ATTEMPTS', 3),
        'retry_delay' => env('MONEY_PORT_RETRY_DELAY', 1000),
    ],
];
