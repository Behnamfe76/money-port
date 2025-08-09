<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class BehPardakhtGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('username'))) {
            throw new PaymentException('BehPardakht username is required');
        }

        if (empty($this->getConfig('password'))) {
            throw new PaymentException('BehPardakht password is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('BehPardakht base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'username' => $this->getConfig('username'),
            'password' => $this->getConfig('password'),
            'amount' => $paymentData->getAmount(),
            'orderId' => $paymentData->getTransactionId(),
            'callBackUrl' => $paymentData->getCallbackUrl(),
            'description' => $paymentData->getDescription(),
            'payerId' => $this->getConfig('payer_id', ''),
        ];

        $response = $this->makeRequest('POST', '/api/payment/request', $requestData);
        
        $this->logOperation('initialize', $requestData, $response);

        if ($response['resultCode'] !== 0) {
            throw new PaymentException("BehPardakht initialization failed: {$response['resultMessage']}");
        }

        return [
            'success' => true,
            'refNum' => $response['refNum'],
            'payment_url' => $response['paymentUrl'],
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['refNum'])) {
            throw new PaymentException('Reference number is required for verification');
        }

        $requestData = [
            'username' => $this->getConfig('username'),
            'password' => $this->getConfig('password'),
            'refNum' => $data['refNum'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/payment/verify', $requestData);
        
        $this->logOperation('verify', $requestData, $response);

        if ($response['resultCode'] !== 0) {
            throw new PaymentException("BehPardakht verification failed: {$response['resultMessage']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['refNum'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        if (empty($data['refNum'])) {
            throw new PaymentException('Reference number is required for refund');
        }

        $requestData = [
            'username' => $this->getConfig('username'),
            'password' => $this->getConfig('password'),
            'refNum' => $data['refNum'],
            'amount' => $data['amount'] ?? 0,
        ];

        $response = $this->makeRequest('POST', '/api/payment/refund', $requestData);
        
        $this->logOperation('refund', $requestData, $response);

        if ($response['resultCode'] !== 0) {
            throw new PaymentException("BehPardakht refund failed: {$response['resultMessage']}");
        }

        return [
            'success' => true,
            'refund_id' => $response['refundId'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getStatus(string $transactionId): array
    {
        $requestData = [
            'username' => $this->getConfig('username'),
            'password' => $this->getConfig('password'),
            'orderId' => $transactionId,
        ];

        $response = $this->makeRequest('GET', '/api/payment/status', $requestData);
        
        $this->logOperation('status_check', $requestData, $response);

        return [
            'success' => $response['resultCode'] === 0,
            'status' => $response['status'] ?? 'unknown',
            'transaction_id' => $transactionId,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getGatewayName(): string
    {
        return 'behpardakht';
    }
}
