<?php

namespace Fereydooni\MoneyPort\DTOs;

use Fereydooni\MoneyPort\Contracts\PaymentDataInterface;

class PaymentData implements PaymentDataInterface
{
    public function __construct(
        private int $amount,
        private string $currency = 'IRR',
        private string $description = '',
        private string $callbackUrl = '',
        private string $transactionId = '',
        private array $additionalData = []
    ) {
        if (empty($this->transactionId)) {
            $this->transactionId = $this->generateTransactionId();
        }
    }

    public function getAmount(): int
    {
        return $this->amount;
    }

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function getDescription(): string
    {
        return $this->description;
    }

    public function getCallbackUrl(): string
    {
        return $this->callbackUrl;
    }

    public function getTransactionId(): string
    {
        return $this->transactionId;
    }

    public function toArray(): array
    {
        return array_merge([
            'amount' => $this->amount,
            'currency' => $this->currency,
            'description' => $this->description,
            'callback_url' => $this->callbackUrl,
            'transaction_id' => $this->transactionId,
        ], $this->additionalData);
    }

    public function setAdditionalData(array $data): self
    {
        $this->additionalData = $data;
        return $this;
    }

    public function getAdditionalData(): array
    {
        return $this->additionalData;
    }

    private function generateTransactionId(): string
    {
        return 'TXN_' . time() . '_' . uniqid();
    }

    public static function create(array $data): self
    {
        return new self(
            amount: $data['amount'] ?? 0,
            currency: $data['currency'] ?? 'IRR',
            description: $data['description'] ?? '',
            callbackUrl: $data['callback_url'] ?? $data['callbackUrl'] ?? '',
            transactionId: $data['transaction_id'] ?? $data['transactionId'] ?? '',
            additionalData: $data['additional_data'] ?? $data['additionalData'] ?? []
        );
    }
}
