<?php

declare(strict_types=1);

namespace App\Exception;

use Exception;

class ApiException extends Exception
{
    public function __construct(
        string $message,
        private readonly int $statusCode,
        private readonly string $errorCode,
        ?Exception $previous = null,
    ) {
        parent::__construct($message, $statusCode, $previous);
    }

    public function getStatusCode(): int
    {
        return $this->statusCode;
    }

    public function getErrorCode(): string
    {
        return $this->errorCode;
    }
}
