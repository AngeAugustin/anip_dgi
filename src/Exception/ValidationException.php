<?php

declare(strict_types=1);

namespace App\Exception;

class ValidationException extends ApiException
{
    public function __construct(string $message, string $errorCode = 'VALIDATION_ERROR')
    {
        parent::__construct($message, 400, $errorCode);
    }
}
