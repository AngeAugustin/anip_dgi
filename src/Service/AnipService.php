<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\AnipResponseDTO;
use App\DTO\ApiSuccessResponseDTO;
use App\Entity\Anip;
use App\Exception\ResourceNotFoundException;
use App\Repository\AnipRepository;
use App\Validator\IdentifierValidator;

readonly class AnipService
{
    public function __construct(
        private AnipRepository $anipRepository,
        private IdentifierValidator $identifierValidator,
    ) {
    }

    public function findByNpi(string $npi): ApiSuccessResponseDTO
    {
        $this->identifierValidator->validateNpi($npi);

        $anip = $this->anipRepository->findOneByNpi($npi);

        if (!$anip instanceof Anip) {
            throw new ResourceNotFoundException('NPI introuvable');
        }

        return new ApiSuccessResponseDTO(
            success: true,
            data: new AnipResponseDTO(
                npi: $anip->getNpi(),
                nom: $anip->getNom(),
                prenom: $anip->getPrenom(),
                telephone: $anip->getTelephone(),
            ),
        );
    }
}
