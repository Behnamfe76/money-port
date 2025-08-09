<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class SepehrGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('terminal_id'))) {
            throw new PaymentException('Sepehr terminal ID is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Sepehr base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'TerminalId' => $this->getConfig('terminal_id'),
            'Amount' => $paymentData->getAmount(),
            'OrderId' => $paymentData->getTransactionId(),
            'LocalDateTime' => date('YmdHis'),
            'ReturnUrl' => $paymentData->getCallbackUrl(),
            'SignData' => $this->generateSignData($paymentData),
        ];

        $response = $this->makeRequest('POST', '/gateway/sepehr/gateway', $requestData);

        $this->logOperation('initialize', $requestData, $response);

        if ($response['Status'] !== 0) {
            throw new PaymentException("Sepehr initialization failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'token' => $response['Token'],
            'payment_url' => $this->getConfig('payment_url', 'https://sep.shaparak.ir/api/v1/Token'),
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
            'TerminalId' => $this->getConfig('terminal_id'),
            'Token' => $data['token'],
            'SignData' => $this->generateVerifySignData($data),
        ];

        $response = $this->makeRequest('POST', '/gateway/sepehr/verify', $requestData);

        $this->logOperation('verify', $requestData, $response);

        if ($response['Status'] !== 0) {
            throw new PaymentException("Sepehr verification failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['RefNum'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        throw new PaymentException('Refund is not supported by Sepehr gateway');
    }

    public function getStatus(string $transactionId): array
    {
        throw new PaymentException('Status checking is not implemented for Sepehr gateway');
    }

    public function getGatewayName(): string
    {
        return 'sepehr';
    }

    private function generateSignData(PaymentDataInterface $paymentData): string
    {
        $data = $this->getConfig('terminal_id') . $paymentData->getTransactionId() . $paymentData->getAmount();
        return hash('sha256', $data . $this->getConfig('secret_key', ''));
    }

    private function generateVerifySignData(array $data): string
    {
        $signData = $this->getConfig('terminal_id') . $data['token'] . $data['amount'];
        return hash('sha256', $signData . $this->getConfig('secret_key', ''));
    }
}
