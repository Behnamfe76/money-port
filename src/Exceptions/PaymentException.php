<?php

namespace Fereydooni\MoneyPort\Exceptions;

use Exception;

class PaymentException extends Exception
{
    protected $code = 0;
    protected $message = 'Payment operation failed';

    public function __construct(string $message = '', int $code = 0, ?Exception $previous = null)
    {
        parent::__construct($message, $code, $previous);
    }
}
