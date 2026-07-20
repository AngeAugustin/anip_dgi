<?php

declare(strict_types=1);

namespace App\Tests\Validator;

use App\Validator\Constraints\Npi;
use App\Validator\Constraints\NpiValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * @extends ConstraintValidatorTestCase<NpiValidator>
 */
final class NpiValidatorTest extends ConstraintValidatorTestCase
{
    protected function createValidator(): NpiValidator
    {
        return new NpiValidator();
    }

    public function testValidNpi(): void
    {
        $this->validator->validate('1234567890123456', new Npi());

        $this->assertNoViolation();
    }

    #[DataProvider('invalidProvider')]
    public function testInvalidNpi(mixed $value): void
    {
        $constraint = new Npi();

        $this->validator->validate($value, $constraint);

        $this->buildViolation($constraint->message)->assertRaised();
    }

    /**
     * @return iterable<string, array{0: mixed}>
     */
    public static function invalidProvider(): iterable
    {
        yield 'null' => [null];
        yield 'empty' => [''];
        yield 'short' => ['123'];
        yield 'letters' => ['ABCDEFGHIJKLMNOP'];
    }
}
