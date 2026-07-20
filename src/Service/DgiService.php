<?php

declare(strict_types=1);

namespace App\Service;

use App\DTO\ApiSuccessResponseDTO;
use App\DTO\DgiResponseDTO;
use App\Entity\Dgi;
use App\Exception\ResourceNotFoundException;
use App\Repository\DgiRepository;
use App\Validator\IdentifierValidator;

readonly class DgiService
{
    public function __construct(
        private DgiRepository $dgiRepository,
        private IdentifierValidator $identifierValidator,
    ) {
    }

    public function findByIfu(string $ifu): ApiSuccessResponseDTO
    {
        $this->identifierValidator->validateIfu($ifu);

        $dgi = $this->dgiRepository->findOneByIfu($ifu);

        if (!$dgi instanceof Dgi) {
            throw new ResourceNotFoundException('IFU introuvable');
        }

        return new ApiSuccessResponseDTO(
            success: true,
            data: new DgiResponseDTO(
                ifu: $dgi->getIfu(),
                raisonSociale: $dgi->getRaisonSociale(),
            ),
        );
    }
}
