<?php

namespace Fereydooni\MoneyPort\Gateways;

use Fereydooni\MoneyPort\Abstracts\AbstractPaymentGateway;
use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;
use Fereydooni\MoneyPort\DTOs\PaymentData;
use Fereydooni\MoneyPort\Exceptions\PaymentException;

class MellatGateway extends AbstractPaymentGateway
{
    protected function validateConfig(): void
    {
        if (empty($this->getConfig('terminal_id'))) {
            throw new PaymentException('Mellat terminal ID is required');
        }

        if (empty($this->getConfig('username'))) {
            throw new PaymentException('Mellat username is required');
        }

        if (empty($this->getConfig('password'))) {
            throw new PaymentException('Mellat password is required');
        }

        if (empty($this->getConfig('base_url'))) {
            throw new PaymentException('Mellat base URL is required');
        }
    }

    public function initialize(array $data): array
    {
        $paymentData = PaymentData::create($data);
        $this->validatePaymentData($paymentData);

        $requestData = [
            'TerminalId' => $this->getConfig('terminal_id'),
            'UserName' => $this->getConfig('username'),
            'UserPassword' => $this->getConfig('password'),
            'OrderId' => $paymentData->getTransactionId(),
            'Amount' => $paymentData->getAmount(),
            'LocalDate' => date('Ymd'),
            'LocalTime' => date('His'),
            'AdditionalData' => $paymentData->getDescription(),
            'CallBackUrl' => $paymentData->getCallbackUrl(),
        ];

        $response = $this->makeRequest('POST', '/pgws/ws/payment/bpPayRequest.asmx', $requestData);
        
        $this->logOperation('initialize', $requestData, $response);

        if ($response['ReturnCode'] !== '0') {
            throw new PaymentException("Mellat initialization failed: {$response['ReturnCode']}");
        }

        return [
            'success' => true,
            'ref_id' => $response['RefId'],
            'payment_url' => $this->getConfig('payment_url'),
            'transaction_id' => $paymentData->getTransactionId(),
            'gateway' => $this->getGatewayName()
        ];
    }

    public function verify(array $data): array
    {
        if (empty($data['ref_id'])) {
            throw new PaymentException('Ref ID is required for verification');
        }

        $requestData = [
            'TerminalId' => $this->getConfig('terminal_id'),
            'UserName' => $this->getConfig('username'),
            'UserPassword' => $this->getConfig('password'),
            'OrderId' => $data['transaction_id'] ?? '',
            'SaleOrderId' => $data['ref_id'],
            'SaleReferenceId' => $data['sale_reference_id'] ?? '',
        ];

        $response = $this->makeRequest('POST', '/pgws/ws/payment/bpVerifyRequest.asmx', $requestData);
        
        $this->logOperation('verify', $requestData, $response);

        if ($response['ReturnCode'] !== '0') {
            throw new PaymentException("Mellat verification failed: {$response['ReturnCode']}");
        }

        return [
            'success' => true,
            'ref_id' => $data['ref_id'],
            'amount' => $data['amount'] ?? 0,
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function refund(array $data): array
    {
        if (empty($data['ref_id'])) {
            throw new PaymentException('Ref ID is required for refund');
        }

        $requestData = [
            'TerminalId' => $this->getConfig('terminal_id'),
            'UserName' => $this->getConfig('username'),
            'UserPassword' => $this->getConfig('password'),
            'OrderId' => $data['transaction_id'] ?? '',
            'SaleOrderId' => $data['ref_id'],
            'SaleReferenceId' => $data['sale_reference_id'] ?? '',
        ];

        $response = $this->makeRequest('POST', '/pgws/ws/payment/bpSettleRequest.asmx', $requestData);
        
        $this->logOperation('refund', $requestData, $response);

        if ($response['ReturnCode'] !== '0') {
            throw new PaymentException("Mellat refund failed: {$response['ReturnCode']}");
        }

        return [
            'success' => true,
            'ref_id' => $data['ref_id'],
            'transaction_id' => $data['transaction_id'] ?? null,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getStatus(string $transactionId): array
    {
        $requestData = [
            'TerminalId' => $this->getConfig('terminal_id'),
            'UserName' => $this->getConfig('username'),
            'UserPassword' => $this->getConfig('password'),
            'OrderId' => $transactionId,
        ];

        $response = $this->makeRequest('POST', '/pgws/ws/payment/bpInquiryRequest.asmx', $requestData);
        
        $this->logOperation('status_check', $requestData, $response);

        return [
            'success' => $response['ReturnCode'] === '0',
            'status' => $response['ReturnCode'],
            'transaction_id' => $transactionId,
            'gateway' => $this->getGatewayName()
        ];
    }

    public function getGatewayName(): string
    {
        return 'mellat';
    }
}
