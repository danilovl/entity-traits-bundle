<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    LatitudeRange,
    LatitudeRangeValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<LatitudeRangeValidator> */
final class LatitudeRangeValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new LatitudeRange);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidValuesCases')]
    public function testValidValues(int | float | string $value): void
    {
        $this->validator->validate($value, new LatitudeRange);
        $this->assertNoViolation();
    }

    #[DataProvider('provideOutOfRangeCases')]
    public function testOutOfRange(int | float $value): void
    {
        $this->validator->validate($value, new LatitudeRange);
        $this->buildViolation('Latitude must be between -90 and 90, got {{ value }}.')
            ->setParameter('{{ value }}', (string) $value)
            ->assertRaised();
    }

    public function testNonNumericThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate('abc', new LatitudeRange);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate(0, new NotBlank);
    }

    /**
     * @return Generator<array-key, array{int|float|string}>
     */
    public static function provideValidValuesCases(): Generator
    {
        yield [0];
        yield [-90];
        yield [90];
        yield [45.5];
        yield ['-12.34'];
    }

    /**
     * @return Generator<array-key, array{int|float}>
     */
    public static function provideOutOfRangeCases(): Generator
    {
        yield [-90.01];
        yield [90.01];
        yield [180];
        yield [-181];
    }

    protected function createValidator(): LatitudeRangeValidator
    {
        return new LatitudeRangeValidator;
    }
}
