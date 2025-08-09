<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class NextPayGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('api_key'))) {
            throw new PaymentException('NextPay API key is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('NextPay base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'api_key' => $this->getConfig('api_key'),
            'order_id' => $paymentData->getTransactionId(),
            'amount' => $paymentData->getAmount(),
            'callback_uri' => $paymentData->getCallbackUrl(),
            'customer_phone' => $this->getConfig('customer_phone', ''),
            'custom_json_fields' => json_encode([
                'description' => $paymentData->getDescription(),
                'currency' => $paymentData->getCurrency(),
            ]),
        ];

        $response = $this->makeRequest('POST', '/api/v1/transactions/request', $requestData);

        $this->logOperation('initialize', $requestData, $response);

        if ($response['code'] !== 0) {
            throw new PaymentException("NextPay initialization failed: {$response['message']}");
        }

        return [
            'success' => true,
            'trans_id' => $response['trans_id'],
            'payment_url' => $response['payment_url'],
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['trans_id'])) {
            throw new PaymentException('Transaction ID is required for verification');
        }

        $requestData = [
            'api_key' => $this->getConfig('api_key'),
            'trans_id' => $data['trans_id'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/v1/transactions/verify', $requestData);

        $this->logOperation('verify', $requestData, $response);

        if ($response['code'] !== 0) {
            throw new PaymentException("NextPay verification failed: {$response['message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['shaparak_ref_id'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        if (empty($data['trans_id'])) {
            throw new PaymentException('Transaction ID is required for refund');
        }

        $requestData = [
            'api_key' => $this->getConfig('api_key'),
            'trans_id' => $data['trans_id'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/v1/transactions/refund', $requestData);

        $this->logOperation('refund', $requestData, $response);

        if ($response['code'] !== 0) {
            throw new PaymentException("NextPay refund failed: {$response['message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['refund_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getStatus(string $transactionId): array
    {
        $requestData = [
            'api_key' => $this->getConfig('api_key'),
            'order_id' => $transactionId,
        ];

        $response = $this->makeRequest('GET', '/api/v1/transactions/inquiry', $requestData);

        $this->logOperation('status_check', $requestData, $response);

        return [
            'success' => $response['code'] === 0,
            'status' => $response['status'] ?? 'unknown',
            'transaction_id' => $transactionId,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getGatewayName(): string
    {
        return 'nextpay';
    }
}
