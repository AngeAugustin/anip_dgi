<?php

declare(strict_types=1);

namespace App\DTO;

readonly class AnipResponseDTO
{
    public function __construct(
        public string $npi,
        public string $nom,
        public string $prenom,
        public string $telephone,
    ) {
    }
}
