<?php

namespace Fereydooni\MoneyPort\Services;

use Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface;
use Fereydooni\MoneyPort\Exceptions\PaymentException;
use Fereydooni\MoneyPort\Gateways\BehPardakhtGateway;
use Fereydooni\MoneyPort\Gateways\IDPayGateway;
use Fereydooni\MoneyPort\Gateways\MellatGateway;
use Fereydooni\MoneyPort\Gateways\NextPayGateway;
use Fereydooni\MoneyPort\Gateways\ParsianGateway;
use Fereydooni\MoneyPort\Gateways\PasargadGateway;
use Fereydooni\MoneyPort\Gateways\SamanGateway;
use Fereydooni\MoneyPort\Gateways\SepehrGateway;
use Fereydooni\MoneyPort\Gateways\ShaparakGateway;
use Fereydooni\MoneyPort\Gateways\ZarinpalGateway;
use Illuminate\Support\Facades\Config;

class PaymentManager
{
    private array $gateways = [];
    private string $defaultGateway;

    public function __construct()
    {
        $this->defaultGateway = Config::get('money-port.default_gateway', 'zarinpal');
        $this->registerDefaultGateways();
    }

    private function registerDefaultGateways(): void
    {
        // Register all 10 Iranian payment gateways
        $this->registerGateway('zarinpal', new ZarinpalGateway());
        $this->registerGateway('mellat', new MellatGateway());
        $this->registerGateway('parsian', new ParsianGateway());
        $this->registerGateway('saman', new SamanGateway());
        $this->registerGateway('pasargad', new PasargadGateway());
        $this->registerGateway('idpay', new IDPayGateway());
        $this->registerGateway('nextpay', new NextPayGateway());
        $this->registerGateway('sepehr', new SepehrGateway());
        $this->registerGateway('shaparak', new ShaparakGateway());
        $this->registerGateway('behpardakht', new BehPardakhtGateway());
    }

    public function registerGateway(string $name, PaymentGatewayInterface $gateway): void
    {
        $this->gateways[$name] = $gateway;
    }

    public function getGateway(string $name = null): PaymentGatewayInterface
    {
        $gatewayName = $name ?? $this->defaultGateway;

        if (!isset($this->gateways[$gatewayName])) {
            throw new PaymentException("Payment gateway '{$gatewayName}' not found");
        }

        return $this->gateways[$gatewayName];
    }

    public function getAvailableGateways(): array
    {
        return array_keys($this->gateways);
    }

    public function initialize(array $data, string $gateway = null): array
    {
        return $this->getGateway($gateway)->initialize($data);
    }

    public function verify(array $data, string $gateway = null): array
    {
        return $this->getGateway($gateway)->verify($data);
    }

    public function refund(array $data, string $gateway = null): array
    {
        return $this->getGateway($gateway)->refund($data);
    }

    public function getStatus(string $transactionId, string $gateway = null): array
    {
        return $this->getGateway($gateway)->getStatus($transactionId);
    }

    public function getGatewayConfig(string $gatewayName): array
    {
        return Config::get("money-port.gateways.{$gatewayName}", []);
    }
}
