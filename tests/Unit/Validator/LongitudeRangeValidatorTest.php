<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    LongitudeRange,
    LongitudeRangeValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<LongitudeRangeValidator> */
final class LongitudeRangeValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new LongitudeRange);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidValuesCases')]
    public function testValidValues(int | float | string $value): void
    {
        $this->validator->validate($value, new LongitudeRange);
        $this->assertNoViolation();
    }

    #[DataProvider('provideOutOfRangeCases')]
    public function testOutOfRange(int | float $value): void
    {
        $this->validator->validate($value, new LongitudeRange);
        $this->buildViolation('Longitude must be between -180 and 180, got {{ value }}.')
            ->setParameter('{{ value }}', (string) $value)
            ->assertRaised();
    }

    public function testNonNumericThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate('abc', new LongitudeRange);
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
        yield [-180];
        yield [180];
        yield [123.45];
        yield ['-67.89'];
    }

    /**
     * @return Generator<array-key, array{int|float}>
     */
    public static function provideOutOfRangeCases(): Generator
    {
        yield [-180.01];
        yield [180.01];
        yield [360];
    }

    protected function createValidator(): LongitudeRangeValidator
    {
        return new LongitudeRangeValidator;
    }
}
