<?php

namespace Fereydooni\MoneyPort\Contracts;

interface PaymentDataInterface
{
    /**
     * Get the amount in the smallest currency unit (e.g., Rials for Iran)
     *
     * @return int
     */
    public function getAmount(): int;

    /**
     * Get the currency code
     *
     * @return string
     */
    public function getCurrency(): string;

    /**
     * Get the transaction description
     *
     * @return string
     */
    public function getDescription(): string;

    /**
     * Get the callback URL
     *
     * @return string
     */
    public function getCallbackUrl(): string;

    /**
     * Get the transaction ID
     *
     * @return string
     */
    public function getTransactionId(): string;

    /**
     * Get additional data as array
     *
     * @return array
     */
    public function toArray(): array;
}
