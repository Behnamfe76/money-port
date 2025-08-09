<?php

namespace Fereydooni\MoneyPort\Services;

use Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface;
use Fereydooni\MoneyPort\Enums\Gateway;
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
    private Gateway $defaultGateway;
    private ?Gateway $currentGateway = null;

    public function __construct()
    {
        $this->defaultGateway = Gateway::ZARINPAL;
        $this->registerEnabledGateways();
    }

    private function registerEnabledGateways(): void
    {
        $config = Config::get('money-port.gateways', []);

        // Only register gateways that are enabled in config
        if (($config['zarinpal']['enabled'] ?? true)) {
            $this->registerGateway(Gateway::ZARINPAL, new ZarinpalGateway($config['zarinpal'] ?? []));
        }

        if (($config['mellat']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::MELLAT, new MellatGateway($config['mellat'] ?? []));
        }

        if (($config['parsian']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::PARSIAN, new ParsianGateway($config['parsian'] ?? []));
        }

        if (($config['saman']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::SAMAN, new SamanGateway($config['saman'] ?? []));
        }

        if (($config['pasargad']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::PASARGAD, new PasargadGateway($config['pasargad'] ?? []));
        }

        if (($config['idpay']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::IDPAY, new IDPayGateway($config['idpay'] ?? []));
        }

        if (($config['nextpay']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::NEXTPAY, new NextPayGateway($config['nextpay'] ?? []));
        }

        if (($config['sepehr']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::SEPEHR, new SepehrGateway($config['sepehr'] ?? []));
        }

        if (($config['shaparak']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::SHAPARAK, new ShaparakGateway($config['shaparak'] ?? []));
        }

        if (($config['behpardakht']['enabled'] ?? false)) {
            $this->registerGateway(Gateway::BEHPARDAKHT, new BehPardakhtGateway($config['behpardakht'] ?? []));
        }
    }

    public function registerGateway(Gateway $name, PaymentGatewayInterface $gateway): void
    {
        $this->gateways[$name->value] = $gateway;
    }

    public function getGateway(?string $name = null): PaymentGatewayInterface
    {
        $gatewayName = $name ?? $this->currentGateway?->value ?? $this->defaultGateway->value;

        if (!isset($this->gateways[$gatewayName])) {
            throw new PaymentException("Payment gateway '{$gatewayName}' not found");
        }

        return $this->gateways[$gatewayName];
    }

    public function getAvailableGateways(): array
    {
        return array_keys($this->gateways);
    }

    public function initialize(array $data, ?string $gateway = null): array
    {
        // Set current gateway if specified, otherwise use default
        if ($gateway) {
            $gatewayEnum = Gateway::fromString($gateway);
            if (!$gatewayEnum) {
                throw new PaymentException("Invalid gateway '{$gateway}'");
            }
            $this->currentGateway = $gatewayEnum;
        } else {
            $this->currentGateway = $this->defaultGateway;
        }

        return $this->getGateway()->initialize($data);
    }

    public function verify(array $data, ?string $gateway = null): array
    {
        if ($gateway) {
            $gatewayEnum = Gateway::fromString($gateway);
            if (!$gatewayEnum) {
                throw new PaymentException("Invalid gateway '{$gateway}'");
            }
            $this->currentGateway = $gatewayEnum;
        }

        return $this->getGateway()->verify($data);
    }

    public function refund(array $data, ?string $gateway = null): array
    {
        if ($gateway) {
            $gatewayEnum = Gateway::fromString($gateway);
            if (!$gatewayEnum) {
                throw new PaymentException("Invalid gateway '{$gateway}'");
            }
            $this->currentGateway = $gatewayEnum;
        }

        return $this->getGateway()->refund($data);
    }

    public function getStatus(string $transactionId, ?string $gateway = null): array
    {
        if ($gateway) {
            $gatewayEnum = Gateway::fromString($gateway);
            if (!$gatewayEnum) {
                throw new PaymentException("Invalid gateway '{$gateway}'");
            }
            $this->currentGateway = $gatewayEnum;
        }

        return $this->getGateway()->getStatus($transactionId);
    }

    public function getGatewayConfig(string $gatewayName): array
    {
        return Config::get("money-port.gateways.{$gatewayName}", []);
    }

    public function getCurrentGateway(): ?Gateway
    {
        return $this->currentGateway;
    }

    public function getDefaultGateway(): Gateway
    {
        return $this->defaultGateway;
    }
}
