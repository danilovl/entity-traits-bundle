<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Currency,
    CurrencyValidator};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;

/** @extends ConstraintValidatorTestCase<CurrencyValidator> */
final class CurrencyValidatorTest extends ConstraintValidatorTestCase
{
    protected function createValidator(): CurrencyValidator
    {
        return new CurrencyValidator;
    }

    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Currency);
        $this->assertNoViolation();
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideValidCurrencyCases(): iterable
    {
        yield ['EUR'];
        yield ['USD'];
        yield ['JPY'];
        yield ['gbp']; // case-insensitive
    }

    #[DataProvider('provideValidCurrencyCases')]
    public function testValidCurrency(string $code): void
    {
        $this->validator->validate($code, new Currency);
        $this->assertNoViolation();
    }

    /**
     * @return iterable<array{string}>
     */
    public static function provideInvalidCurrencyCases(): iterable
    {
        yield ['XYZ'];
        yield ['EU']; // too short
        yield ['EUROS'];
    }

    #[DataProvider('provideInvalidCurrencyCases')]
    public function testInvalidCurrency(string $code): void
    {
        $this->validator->validate($code, new Currency);
        $this->buildViolation('Value "{{ value }}" is not a valid ISO 4217 currency code.')
            ->setParameter('{{ value }}', $code)
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Currency);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('EUR', new NotBlank);
    }
}
