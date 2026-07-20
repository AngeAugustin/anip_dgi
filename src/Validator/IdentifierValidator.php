<?php

declare(strict_types=1);

namespace App\Validator;

use App\Exception\ValidationException;
use App\Validator\Constraints\Ifu;
use App\Validator\Constraints\Npi;
use Symfony\Component\Validator\Validator\ValidatorInterface;

readonly class IdentifierValidator
{
    public function __construct(
        private ValidatorInterface $validator,
    ) {
    }

    public function validateIfu(string $ifu): void
    {
        $violations = $this->validator->validate($ifu, new Ifu());

        if (count($violations) > 0) {
            throw new ValidationException($violations[0]->getMessage());
        }
    }

    public function validateNpi(string $npi): void
    {
        $violations = $this->validator->validate($npi, new Npi());

        if (count($violations) > 0) {
            throw new ValidationException($violations[0]->getMessage());
        }
    }
}
