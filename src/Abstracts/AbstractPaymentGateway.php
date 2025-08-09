<?php

namespace Fereydooni\MoneyPort\Abstracts;

use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\Contracts\PaymentGatewayInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

abstract class AbstractPaymentGateway implements PaymentGatewayInterface
{
    protected array $config;
    protected string $baseUrl;
    protected array $headers;

    public function __construct(array $config = [])
    {
        $this->config = $config;
        $this->baseUrl = $config['base_url'] ?? '';
        $this->headers = $config['headers'] ?? [];
        $this->validateConfig();
    }

    /**
     * Validate gateway configuration
     *
     * @throws PaymentException
     */
    abstract protected function validateConfig(): void;

    /**
     * Make HTTP request to gateway
     *
     * @param string $method
     * @param string $endpoint
     * @param array $data
     * @return array
     * @throws PaymentException
     */
    protected function makeRequest(string $method, string $endpoint, array $data = []): array
    {
        try {
            $url = $this->baseUrl . $endpoint;
            
            $response = Http::withHeaders($this->headers)
                ->timeout(30)
                ->send($method, $url, $data);

            if (!$response->successful()) {
                throw new PaymentException(
                    "Gateway request failed: {$response->status()} - {$response->body()}"
                );
            }

            return $response->json();
        } catch (\Exception $e) {
            Log::error('Payment gateway request failed', [
                'gateway' => $this->getGatewayName(),
                'endpoint' => $endpoint,
                'data' => $data,
                'error' => $e->getMessage()
            ]);

            throw new PaymentException(
                "Gateway request failed: {$e->getMessage()}"
            );
        }
    }

    /**
     * Log payment operation
     *
     * @param string $operation
     * @param array $data
     * @param array $response
     */
    protected function logOperation(string $operation, array $data, array $response): void
    {
        Log::info("Payment gateway {$operation}", [
            'gateway' => $this->getGatewayName(),
            'operation' => $operation,
            'request_data' => $data,
            'response' => $response
        ]);
    }

    /**
     * Validate payment data
     *
     * @param PaymentDataInterface $paymentData
     * @throws PaymentException
     */
    protected function validatePaymentData(PaymentDataInterface $paymentData): void
    {
        if ($paymentData->getAmount() <= 0) {
            throw new PaymentException('Payment amount must be greater than zero');
        }

        if (empty($paymentData->getCallbackUrl())) {
            throw new PaymentException('Callback URL is required');
        }

        if (empty($paymentData->getTransactionId())) {
            throw new PaymentException('Transaction ID is required');
        }
    }

    /**
     * Get configuration value
     *
     * @param string $key
     * @param mixed $default
     * @return mixed
     */
    protected function getConfig(string $key, mixed $default = null): mixed
    {
        return $this->config[$key] ?? $default;
    }
}
