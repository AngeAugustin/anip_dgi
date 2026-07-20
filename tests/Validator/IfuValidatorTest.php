<?php

declare(strict_types=1);

namespace App\Tests\Validator;

use App\Validator\Constraints\Ifu;
use App\Validator\Constraints\IfuValidator;
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/**
 * @extends ConstraintValidatorTestCase<IfuValidator>
 */
final class IfuValidatorTest extends ConstraintValidatorTestCase
{
    protected function createValidator(): IfuValidator
    {
        return new IfuValidator();
    }

    public function testValidIfu(): void
    {
        $this->validator->validate('1234567890123', new Ifu());

        $this->assertNoViolation();
    }

    #[DataProvider('invalidProvider')]
    public function testInvalidIfu(mixed $value): void
    {
        $constraint = new Ifu();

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
        yield 'letters' => ['ABCDEFGHIJKLM'];
    }
}
