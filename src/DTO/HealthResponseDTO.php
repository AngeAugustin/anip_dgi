<?php

declare(strict_types=1);

namespace App\DTO;

readonly class HealthResponseDTO
{
    public function __construct(
        public string $status,
        public string $database,
        public string $timestamp,
    ) {
    }
}
