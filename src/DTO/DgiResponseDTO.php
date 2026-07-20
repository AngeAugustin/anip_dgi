<?php

declare(strict_types=1);

namespace App\DTO;

readonly class DgiResponseDTO
{
    public function __construct(
        public string $ifu,
        public string $raisonSociale,
    ) {
    }
}
