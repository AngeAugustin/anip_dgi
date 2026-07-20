<?php

declare(strict_types=1);

namespace App\Exception;

class ResourceNotFoundException extends ApiException
{
    public function __construct(string $message, string $errorCode = 'NOT_FOUND')
    {
        parent::__construct($message, 404, $errorCode);
    }
}
