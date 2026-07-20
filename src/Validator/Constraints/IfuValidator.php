<?php

declare(strict_types=1);

namespace App\Validator\Constraints;

use Symfony\Component\Validator\Constraint;
use Symfony\Component\Validator\ConstraintValidator;
use Symfony\Component\Validator\Exception\UnexpectedTypeException;
use Symfony\Component\Validator\Exception\UnexpectedValueException;

class IfuValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof Ifu) {
            throw new UnexpectedTypeException($constraint, Ifu::class);
        }

        if (null === $value || '' === $value) {
            $this->context->buildViolation($constraint->message)->addViolation();

            return;
        }

        if (!is_string($value) && !is_numeric($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $value = (string) $value;

        if (!ctype_digit($value) || strlen($value) !== $constraint->exactLength) {
            $this->context->buildViolation($constraint->message)->addViolation();
        }
    }
}
