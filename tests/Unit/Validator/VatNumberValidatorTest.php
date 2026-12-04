<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Symfony\Component\Validator\Constraints\NotBlank;
use Danilovl\EntityTraitsBundle\Validator\{
    VatNumber,
    VatNumberValidator
};
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<VatNumberValidator> */
final class VatNumberValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new VatNumber);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidVatCases')]
    public function testValidVat(string $vat): void
    {
        $this->validator->validate($vat, new VatNumber);
        $this->assertNoViolation();
    }

    #[DataProvider('provideInvalidVatCases')]
    public function testInvalidVat(string $vat): void
    {
        $this->validator->validate($vat, new VatNumber);
        $this->buildViolation('Value "{{ value }}" is not a valid VAT number.')
            ->setParameter('{{ value }}', $vat)
            ->assertRaised();
    }

    public function testIgnoresWhitespaceAndCase(): void
    {
        $this->validator->validate('de 123 456 789', new VatNumber);
        $this->assertNoViolation();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new VatNumber);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('DE123456789', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidVatCases(): Generator
    {
        yield ['DE123456789'];
        yield ['BE0123456789'];
        yield ['FR12345678901'];
        yield ['NL123456789B01'];
        yield ['ATU12345678'];
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideInvalidVatCases(): Generator
    {
        yield 'unknown country' => ['ZZ123456789'];
        yield 'too short' => ['DE'];
        yield 'wrong DE length' => ['DE12345'];
        yield 'wrong NL format' => ['NL123456789X01'];
    }

    protected function createValidator(): VatNumberValidator
    {
        return new VatNumberValidator;
    }
}
