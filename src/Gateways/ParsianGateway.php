<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class ParsianGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('pin'))) {
            throw new PaymentException('Parsian PIN is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Parsian base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'Pin' => $this->getConfig('pin'),
            'Amount' => $paymentData->getAmount(),
            'OrderId' => $paymentData->getTransactionId(),
            'CallbackUrl' => $paymentData->getCallbackUrl(),
            'Originator' => $this->getConfig('originator', ''),
        ];

        $response = $this->makeRequest('POST', '/pep.shaparak.ir/Api/ServiceProvider.asmx', $requestData);

        $this->logOperation('initialize', $requestData, $response);

        if ($response['Status'] !== 0) {
            throw new PaymentException("Parsian initialization failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'token' => $response['Token'],
            'payment_url' => $this->getConfig('payment_url', 'https://pep.shaparak.ir/gateway/default.aspx'),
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
            'Pin' => $this->getConfig('pin'),
            'Token' => $data['token'],
        ];

        $response = $this->makeRequest('POST', '/pep.shaparak.ir/Api/ServiceProvider.asmx', $requestData);

        $this->logOperation('verify', $requestData, $response);

        if ($response['Status'] !== 0) {
            throw new PaymentException("Parsian verification failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['RRN'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        throw new PaymentException('Refund is not supported by Parsian gateway');
    }

    public function getStatus(string $transactionId): array
    {
        throw new PaymentException('Status checking is not implemented for Parsian gateway');
    }

    public function getGatewayName(): string
    {
        return 'parsian';
    }
}
