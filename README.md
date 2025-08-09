# MoneyPort - Laravel Payment Package

A comprehensive Laravel payment package with strategy pattern for multiple payment gateways, specifically designed for Iranian payment gateways.

## Features

- 🚀 **Strategy Pattern Implementation** - Easy to switch between different payment gateways
- 🔌 **Multiple Gateway Support** - Zarinpal, Mellat, and easily extensible for more
- 🛡️ **Type Safety** - Built with PHP 8.1+ features and strict typing
- 📝 **Comprehensive Logging** - All payment operations are logged for debugging
- 🔧 **Easy Configuration** - Simple configuration file with environment variables
- 🎯 **Laravel Integration** - Native Laravel service provider and facade
- 🚀 **Octane Compatible** - Uses scoped bindings for better Octane performance
- 📦 **Package Ready** - Easy to install and use in any Laravel project

## Supported Gateways

- **Zarinpal** - Popular Iranian payment gateway
- **Mellat** - Bank Mellat payment gateway
- **Extensible** - Easy to add new gateways

## Requirements

- PHP 8.1 or higher
- Laravel 10.x or 11.x
- Guzzle HTTP Client

## Laravel Octane Compatibility

This package is fully compatible with Laravel Octane. It uses `scoped()` bindings instead of `singleton()` to ensure that:

- Each request gets a fresh instance of the PaymentManager
- No state pollution between requests
- Better memory management in long-running processes
- Optimal performance in Octane environments

## Installation

1. **Install the package via Composer:**

```bash
composer require fereydooni/money-port
```

2. **Publish the configuration file:**

```bash
php artisan vendor:publish --tag=money-port-config
```

3. **Add environment variables to your `.env` file:**

```env
# Default Gateway
MONEY_PORT_DEFAULT_GATEWAY=zarinpal

# Zarinpal Configuration
ZARINPAL_MERCHANT_ID=your_merchant_id_here
ZARINPAL_BASE_URL=https://api.zarinpal.com

# Mellat Configuration
MELLAT_TERMINAL_ID=your_terminal_id_here
MELLAT_USERNAME=your_username_here
MELLAT_PASSWORD=your_password_here
MELLAT_BASE_URL=https://bpm.shaparak.ir
MELLAT_PAYMENT_URL=https://bpm.shaparak.ir/pgwchannel/startpay.mellat

# Optional Configuration
MONEY_PORT_LOGGING_ENABLED=true
MONEY_PORT_LOG_LEVEL=info
MONEY_PORT_REQUEST_TIMEOUT=30
MONEY_PORT_CONNECTION_TIMEOUT=10
```

## Basic Usage

### Using the Facade

```php
use Fereydooni\MoneyPort\Facades\MoneyPort;

// Initialize a payment
$paymentData = [
    'amount' => 100000, // Amount in Rials
    'description' => 'Payment for order #123',
    'callback_url' => 'https://yourdomain.com/payment/callback',
];

$result = MoneyPort::initialize($paymentData);

// Verify a payment
$verificationData = [
    'authority' => 'received_authority_from_callback',
    'amount' => 100000,
    'transaction_id' => 'your_transaction_id',
];

$verification = MoneyPort::verify($verificationData);

// Use specific gateway
$zarinpalResult = MoneyPort::gateway('zarinpal')->initialize($paymentData);
```

### Using the Service Class

```php
use Fereydooni\MoneyPort\Services\PaymentManager;

class PaymentController extends Controller
{
    public function __construct(
        private PaymentManager $paymentManager
    ) {}

    public function initialize(Request $request)
    {
        $paymentData = [
            'amount' => $request->amount,
            'description' => $request->description,
            'callback_url' => route('payment.callback'),
        ];

        try {
            $result = $this->paymentManager->initialize($paymentData, 'zarinpal');
            
            return response()->json([
                'success' => true,
                'payment_url' => $result['payment_url'],
                'authority' => $result['authority'],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    public function callback(Request $request)
    {
        try {
            $verification = $this->paymentManager->verify([
                'authority' => $request->authority,
                'amount' => $request->amount,
                'transaction_id' => $request->transaction_id,
            ], 'zarinpal');

            // Process successful payment
            return redirect()->route('payment.success');
        } catch (\Exception $e) {
            // Handle payment failure
            return redirect()->route('payment.failed');
        }
    }
}
```

### Creating Payment Data

```php
use Fereydooni\MoneyPort\DTOs\PaymentData;

// Create payment data with static method
$paymentData = PaymentData::create([
    'amount' => 100000,
    'currency' => 'IRR',
    'description' => 'Order payment',
    'callback_url' => 'https://yourdomain.com/callback',
    'transaction_id' => 'TXN_123',
    'additional_data' => [
        'order_id' => 123,
        'user_id' => 456,
    ],
]);

// Or create with constructor
$paymentData = new PaymentData(
    amount: 100000,
    currency: 'IRR',
    description: 'Order payment',
    callbackUrl: 'https://yourdomain.com/callback',
    transactionId: 'TXN_123'
);
```

## Adding New Gateways

To add a new payment gateway, implement the `PaymentGatewayInterface`:

```php
<?php

namespace App\PaymentGateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;

class CustomGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('api_key'))) {
            throw new PaymentException('API key is required');
        }
    }

    public function initialize(array $data): array
    {
        // Your implementation here
    }

    public function verify(array $data): array
    {
        // Your implementation here
    }

    public function refund(array $data): array
    {
        // Your implementation here
    }

    public function getStatus(string $transactionId): array
    {
        // Your implementation here
    }

    public function getGatewayName(): string
    {
        return 'custom';
    }
}
```

Then register it in your service provider:

```php
use App\PaymentGateways\CustomGateway;

public function boot()
{
    $this->app->make('money-port')->registerGateway('custom', new CustomGateway([
        'api_key' => config('services.custom.api_key'),
        'base_url' => config('services.custom.base_url'),
    ]));
}
```

## Configuration

The package configuration file `config/money-port.php` contains:

- **Default Gateway**: Set the default payment gateway
- **Gateway Configurations**: Individual settings for each gateway
- **Logging Settings**: Control logging behavior
- **Timeout Settings**: HTTP request timeouts

## Error Handling

The package throws `PaymentException` for all payment-related errors:

```php
use Fereydooni\MoneyPort\Exceptions\PaymentException;

try {
    $result = MoneyPort::initialize($paymentData);
} catch (PaymentException $e) {
    // Handle payment-specific errors
    Log::error('Payment failed: ' . $e->getMessage());
} catch (\Exception $e) {
    // Handle other errors
    Log::error('Unexpected error: ' . $e->getMessage());
}
```

## Logging

All payment operations are automatically logged:

- Payment initialization
- Payment verification
- Payment refunds
- Status checks
- Error conditions

Logs include gateway name, operation type, request data, and response data.

## Testing

The package includes testing support with Orchestra Testbench:

```bash
composer test
```

## Contributing

1. Fork the repository
2. Create a feature branch
3. Make your changes
4. Add tests
5. Submit a pull request

## License

This package is open-sourced software licensed under the [MIT license](LICENSE).

## Support

For support, please open an issue on GitHub or contact the maintainer.

## Changelog

### 1.0.0
- Initial release
- Strategy pattern implementation
- Zarinpal and Mellat gateway support
- Laravel service provider and facade
- Comprehensive logging and error handling
