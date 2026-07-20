<?php

declare(strict_types=1);

namespace App\DTO;

readonly class ApiSuccessResponseDTO
{
    /**
     * @param array<string, mixed>|object $data
     */
    public function __construct(
        public bool $success,
        public array|object $data,
    ) {
    }
}
