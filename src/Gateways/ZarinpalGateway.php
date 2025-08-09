<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class ZarinpalGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('merchant_id'))) {
            throw new PaymentException('Zarinpal merchant ID is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Zarinpal base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'merchant_id' => $this->getConfig('merchant_id'),
            'amount' => $paymentData->getAmount(),
            'description' => $paymentData->getDescription(),
            'callback_url' => $paymentData->getCallbackUrl(),
            'metadata' => [
                'transaction_id' => $paymentData->getTransactionId(),
                'currency' => $paymentData->getCurrency(),
            ]
        ];

        $response = $this->makeRequest('POST', '/pg/v4/payment/request.json', $requestData);
        
        $this->logOperation('initialize', $requestData, $response);

        if ($response['data']['code'] !== 100) {
            throw new PaymentException("Zarinpal initialization failed: {$response['errors']['message']}");
        }

        return [
            'success' => true,
            'authority' => $response['data']['authority'],
            'payment_url' => "https://www.zarinpal.com/pg/StartPay/{$response['data']['authority']}",
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['authority'])) {
            throw new PaymentException('Authority is required for verification');
        }

        $requestData = [
            'merchant_id' => $this->getConfig('merchant_id'),
            'authority' => $data['authority'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/pg/v4/payment/verify.json', $requestData);
        
        $this->logOperation('verify', $requestData, $response);

        if ($response['data']['code'] !== 100) {
            throw new PaymentException("Zarinpal verification failed: {$response['errors']['message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['data']['ref_id'],
            'amount' => $response['data']['amount'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        // Zarinpal doesn't support direct refunds, this would need to be handled differently
        throw new PaymentException('Refund is not supported by Zarinpal gateway');
    }

    public function getStatus(string $transactionId): array
    {
        // This would need to be implemented based on Zarinpal's status checking API
        throw new PaymentException('Status checking is not implemented for Zarinpal gateway');
    }

    public function getGatewayName(): string
    {
        return 'zarinpal';
    }
}
