<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class PasargadGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('merchant_code'))) {
            throw new PaymentException('Pasargad merchant code is required');
        }

        if (empty($this->getConfig('terminal_code'))) {
            throw new PaymentException('Pasargad terminal code is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Pasargad base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'MerchantCode' => $this->getConfig('merchant_code'),
            'TerminalCode' => $this->getConfig('terminal_code'),
            'Amount' => $paymentData->getAmount(),
            'InvoiceNumber' => $paymentData->getTransactionId(),
            'InvoiceDate' => date('Y/m/d'),
            'PaymentId' => $paymentData->getTransactionId(),
            'RedirectAddress' => $paymentData->getCallbackUrl(),
            'TimeStamp' => date('Y/m/d H:i:s'),
            'Sign' => $this->generateSign($paymentData),
        ];

        $response = $this->makeRequest('POST', '/pep/api/payment/GetToken', $requestData);

        $this->logOperation('initialize', $requestData, $response);

        if ($response['IsSuccess'] !== true) {
            throw new PaymentException("Pasargad initialization failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'token' => $response['Token'],
            'payment_url' => $this->getConfig('payment_url', 'https://pep.shaparak.ir/payment.aspx'),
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
            'MerchantCode' => $this->getConfig('merchant_code'),
            'TerminalCode' => $this->getConfig('terminal_code'),
            'InvoiceNumber' => $data['transaction_id'] ?? '',
            'InvoiceDate' => date('Y/m/d'),
            'PaymentId' => $data['transaction_id'] ?? '',
            'TimeStamp' => date('Y/m/d H:i:s'),
            'Sign' => $this->generateVerifySign($data),
        ];

        $response = $this->makeRequest('POST', '/pep/api/payment/VerifyPayment', $requestData);

        $this->logOperation('verify', $requestData, $response);

        if ($response['IsSuccess'] !== true) {
            throw new PaymentException("Pasargad verification failed: {$response['Message']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['TraceNumber'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        throw new PaymentException('Refund is not supported by Pasargad gateway');
    }

    public function getStatus(string $transactionId): array
    {
        throw new PaymentException('Status checking is not implemented for Pasargad gateway');
    }

    public function getGatewayName(): string
    {
        return 'pasargad';
    }

    private function generateSign(PaymentDataInterface $paymentData): string
    {
        $data = $this->getConfig('merchant_code') . $this->getConfig('terminal_code') .
                $paymentData->getTransactionId() . $paymentData->getAmount() .
                $paymentData->getCallbackUrl() . date('Y/m/d H:i:s');

        return hash('sha256', $data . $this->getConfig('private_key', ''));
    }

    private function generateVerifySign(array $data): string
    {
        $signData = $this->getConfig('merchant_code') . $this->getConfig('terminal_code') .
                   ($data['transaction_id'] ?? '') . date('Y/m/d H:i:s');

        return hash('sha256', $signData . $this->getConfig('private_key', ''));
    }
}
