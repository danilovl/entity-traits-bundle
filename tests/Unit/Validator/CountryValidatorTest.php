<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Country,
    CountryValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<CountryValidator> */
final class CountryValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Country);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidCountryCases')]
    public function testValidCountry(string $code): void
    {
        $this->validator->validate($code, new Country);
        $this->assertNoViolation();
    }

    #[DataProvider('provideInvalidCountryCases')]
    public function testInvalidCountry(string $code): void
    {
        $this->validator->validate($code, new Country);
        $this->buildViolation('Value "{{ value }}" is not a valid ISO 3166-1 alpha-2 country code.')
            ->setParameter('{{ value }}', $code)
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Country);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('DE', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidCountryCases(): Generator
    {
        yield ['DE'];
        yield ['US'];
        yield ['GB'];
        yield ['fr']; // case-insensitive
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideInvalidCountryCases(): Generator
    {
        yield ['XX'];
        yield ['Germany']; // long form
        yield ['D']; // too short
    }

    protected function createValidator(): CountryValidator
    {
        return new CountryValidator;
    }
}
