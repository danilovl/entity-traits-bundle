<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Locale,
    LocaleValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<LocaleValidator> */
final class LocaleValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Locale);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidLocaleCases')]
    public function testValidLocale(string $locale): void
    {
        $this->validator->validate($locale, new Locale);
        $this->assertNoViolation();
    }

    public function testInvalidLocale(): void
    {
        $this->validator->validate('xx_XX', new Locale);
        $this->buildViolation('Value "{{ value }}" is not a valid locale (BCP 47).')
            ->setParameter('{{ value }}', 'xx_XX')
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Locale);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('en', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidLocaleCases(): Generator
    {
        yield ['en'];
        yield ['en_US'];
        yield ['en-GB']; // BCP-47 dash
        yield ['fr_FR'];
        yield ['de'];
    }

    protected function createValidator(): LocaleValidator
    {
        return new LocaleValidator;
    }
}
