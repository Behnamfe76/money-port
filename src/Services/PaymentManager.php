<?php

namespace Fereydooni\MoneyPort\Services;

use Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;
use Fereydooni\MoneyPort\Gateways\ZarinpalGateway;
use Fereydooni\MoneyPort\Gateways\MellatGateway;
use Illuminate\Support\Facades\Config;

class PaymentManager
{
    private array $gateways = [];
    private ?string $defaultGateway = null;

    public function __construct()
    {
        $this->registerDefaultGateways();
    }

    /**
     * Register default payment gateways
     */
    private function registerDefaultGateways(): void
    {
        $this->registerGateway('zarinpal', new ZarinpalGateway($this->getGatewayConfig('zarinpal')));
        $this->registerGateway('mellat', new MellatGateway($this->getGatewayConfig('mellat')));
        
        $this->defaultGateway = Config::get('money-port.default_gateway', 'zarinpal');
    }

    /**
     * Register a new payment gateway
     *
     * @param string $name
     * @param PaymentGatewayInterface $gateway
     * @return self
     */
    public function registerGateway(string $name, PaymentGatewayInterface $gateway): self
    {
        $this->gateways[$name] = $gateway;
        return $this;
    }

    /**
     * Get a specific gateway by name
     *
     * @param string|null $name
     * @return PaymentGatewayInterface
     * @throws PaymentException
     */
    public function gateway(?string $name = null): PaymentGatewayInterface
    {
        $gatewayName = $name ?? $this->defaultGateway;

        if (!isset($this->gateways[$gatewayName])) {
            throw new PaymentException("Payment gateway '{$gatewayName}' not found");
        }

        return $this->gateways[$gatewayName];
    }

    /**
     * Initialize a payment with the specified gateway
     *
     * @param array $data
     * @param string|null $gateway
     * @return array
     */
    public function initialize(array $data, ?string $gateway = null): array
    {
        return $this->gateway($gateway)->initialize($data);
    }

    /**
     * Verify a payment with the specified gateway
     *
     * @param array $data
     * @param string|null $gateway
     * @return array
     */
    public function verify(array $data, ?string $gateway = null): array
    {
        return $this->gateway($gateway)->verify($data);
    }

    /**
     * Refund a payment with the specified gateway
     *
     * @param array $data
     * @param string|null $gateway
     * @return array
     */
    public function refund(array $data, ?string $gateway = null): array
    {
        return $this->gateway($gateway)->refund($data);
    }

    /**
     * Get payment status from the specified gateway
     *
     * @param string $transactionId
     * @param string|null $gateway
     * @return array
     */
    public function getStatus(string $transactionId, ?string $gateway = null): array
    {
        return $this->gateway($gateway)->getStatus($transactionId);
    }

    /**
     * Get all registered gateways
     *
     * @return array
     */
    public function getGateways(): array
    {
        return array_keys($this->gateways);
    }

    /**
     * Get the default gateway name
     *
     * @return string|null
     */
    public function getDefaultGateway(): ?string
    {
        return $this->defaultGateway;
    }

    /**
     * Set the default gateway
     *
     * @param string $gateway
     * @return self
     */
    public function setDefaultGateway(string $gateway): self
    {
        if (!isset($this->gateways[$gateway])) {
            throw new PaymentException("Gateway '{$gateway}' not found");
        }

        $this->defaultGateway = $gateway;
        return $this;
    }

    /**
     * Get gateway configuration from config
     *
     * @param string $gateway
     * @return array
     */
    private function getGatewayConfig(string $gateway): array
    {
        return Config::get("money-port.gateways.{$gateway}", []);
    }

    /**
     * Create payment data from array
     *
     * @param array $data
     * @return PaymentData
     */
    public function createPaymentData(array $data): PaymentData
    {
        return PaymentData::create($data);
    }
}
