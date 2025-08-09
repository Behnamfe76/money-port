<?php

namespace Fereydooni\MoneyPort\Contracts;

interface PaymentGatewayInterface
{
    /**
     * Initialize a payment transaction
     *
     * @param array $data
     * @return array
     */
    public function initialize(array $data): array;

    /**
     * Verify a payment transaction
     *
     * @param array $data
     * @return array
     */
    public function verify(array $data): array;

    /**
     * Refund a payment transaction
     *
     * @param array $data
     * @return array
     */
    public function refund(array $data): array;

    /**
     * Get payment status
     *
     * @param string $transactionId
     * @return array
     */
    public function getStatus(string $transactionId): array;

    /**
     * Get gateway name
     *
     * @return string
     */
    public function getGatewayName(): string;
}
