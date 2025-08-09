<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class IDPayGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('api_key'))) {
            throw new PaymentException('IDPay API key is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('IDPay base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'order_id' => $paymentData->getTransactionId(),
            'amount' => $paymentData->getAmount(),
            'name' => $this->getConfig('merchant_name', ''),
            'phone' => $this->getConfig('merchant_phone', ''),
            'mail' => $this->getConfig('merchant_email', ''),
            'desc' => $paymentData->getDescription(),
            'callback' => $paymentData->getCallbackUrl(),
        ];

        $response = $this->makeRequest('POST', '/payment', $requestData);

        $this->logOperation('initialize', $requestData, $response);

        if ($response['status'] !== 200) {
            throw new PaymentException("IDPay initialization failed: {$response['error_message']}");
        }

        return [
            'success' => true,
            'id' => $response['id'],
            'payment_url' => $response['link'],
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['id'])) {
            throw new PaymentException('ID is required for verification');
        }

        $requestData = [
            'id' => $data['id'],
            'order_id' => $data['transaction_id'] ?? '',
        ];

        $response = $this->makeRequest('POST', '/payment/verify', $requestData);

        $this->logOperation('verify', $requestData, $response);

        if ($response['status'] !== 200) {
            throw new PaymentException("IDPay verification failed: {$response['error_message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['payment']['track_id'],
            'amount' => $response['payment']['amount'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        if (empty($data['id'])) {
            throw new PaymentException('ID is required for refund');
        }

        $requestData = [
            'id' => $data['id'],
            'order_id' => $data['transaction_id'] ?? '',
        ];

        $response = $this->makeRequest('POST', '/payment/refund', $requestData);

        $this->logOperation('refund', $requestData, $response);

        if ($response['status'] !== 200) {
            throw new PaymentException("IDPay refund failed: {$response['error_message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['refund']['track_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getStatus(string $transactionId): array
    {
        $requestData = [
            'order_id' => $transactionId,
        ];

        $response = $this->makeRequest('GET', '/payment/inquiry', $requestData);

        $this->logOperation('status_check', $requestData, $response);

        return [
            'success' => $response['status'] === 200,
            'status' => $response['payment']['status'] ?? 'unknown',
            'transaction_id' => $transactionId,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getGatewayName(): string
    {
        return 'idpay';
    }
}
