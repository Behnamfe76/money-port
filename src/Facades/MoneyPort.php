<?php

namespace Fereydooni\MoneyPort\Facades;

use Illuminate\Support\Facades\Facade;

/**
 * @method static \Fereydooni\MoneyPort\Services\PaymentManager gateway(?string $name = null)
 * @method static array initialize(array $data, ?string $gateway = null)
 * @method static array verify(array $data, ?string $gateway = null)
 * @method static array refund(array $data, ?string $gateway = null)
 * @method static array getStatus(string $transactionId, ?string $gateway = null)
 * @method static array getAvailableGateways()
 * @method static \Fereydooni\MoneyPort\Enums\Gateway getDefaultGateway()
 * @method static \Fereydooni\MoneyPort\Enums\Gateway|null getCurrentGateway()
 * @method static \Fereydooni\MoneyPort\Services\PaymentManager registerGateway(\Fereydooni\MoneyPort\Enums\Gateway $name, \Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface $gateway)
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
