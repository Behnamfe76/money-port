<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class ShaparakGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('merchant_id'))) {
            throw new PaymentException('Shaparak merchant ID is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Shaparak base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'merchantId' => $this->getConfig('merchant_id'),
            'amount' => $paymentData->getAmount(),
            'orderId' => $paymentData->getTransactionId(),
            'callbackUrl' => $paymentData->getCallbackUrl(),
            'description' => $paymentData->getDescription(),
            'currency' => $paymentData->getCurrency(),
            'timestamp' => time(),
        ];

        $response = $this->makeRequest('POST', '/api/v1/payment/request', $requestData);
        
        $this->logOperation('initialize', $requestData, $response);

        if ($response['status'] !== 'success') {
            throw new PaymentException("Shaparak initialization failed: {$response['message']}");
        }

        return [
            'success' => true,
            'token' => $response['data']['token'],
            'payment_url' => $response['data']['payment_url'],
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['token'])) {
            throw new PaymentException('Token is required for verification');
        }

        $requestData = [
            'merchantId' => $this->getConfig('merchant_id'),
            'token' => $data['token'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/v1/payment/verify', $requestData);
        
        $this->logOperation('verify', $requestData, $response);

        if ($response['status'] !== 'success') {
            throw new PaymentException("Shaparak verification failed: {$response['message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['data']['ref_id'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        if (empty($data['token'])) {
            throw new PaymentException('Token is required for refund');
        }

        $requestData = [
            'merchantId' => $this->getConfig('merchant_id'),
            'token' => $data['token'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/v1/payment/refund', $requestData);
        
        $this->logOperation('refund', $requestData, $response);

        if ($response['status'] !== 'success') {
            throw new PaymentException("Shaparak refund failed: {$response['message']}");
        }

        return [
            'success' => true,
            'refund_id' => $response['data']['refund_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getStatus(string $transactionId): array
    {
        $requestData = [
            'merchantId' => $this->getConfig('merchant_id'),
            'orderId' => $transactionId,
        ];

        $response = $this->makeRequest('GET', '/api/v1/payment/status', $requestData);
        
        $this->logOperation('status_check', $requestData, $response);

        return [
            'success' => $response['status'] === 'success',
            'status' => $response['data']['status'] ?? 'unknown',
            'transaction_id' => $transactionId,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getGatewayName(): string
    {
        return 'shaparak';
    }
}
