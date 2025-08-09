<?php

namespace Fereydooni\MoneyPort\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Fereydooni\MoneyPort\Services\PaymentManager gateway(?string $name = null)
 * @method static array initialize(array $data, ?string $gateway = null)
 * @method static array verify(array $data, ?string $gateway = null)
 * @method static array refund(array $data, ?string $gateway = null)
 * @method static array getStatus(string $transactionId, ?string $gateway = null)
 * @method static array getGateways()
 * @method static string|null getDefaultGateway()
 * @method static \Fereydooni\MoneyPort\Services\PaymentManager setDefaultGateway(string $gateway)
 * @method static \Fereydooni\MoneyPort\DTOs\PaymentData createPaymentData(array $data)
 * @method static \Fereydooni\MoneyPort\Services\PaymentManager registerGateway(string $name, \Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface $gateway)
 *
 * @see \Fereydooni\MoneyPort\Services\PaymentManager
 */
class MoneyPort extends Facade
{
    /**
     * Get the registered name of the component.
     *
     * @return string
     */
    protected static function getFacadeAccessor()
    {
        return 'money-port';
    }
}
