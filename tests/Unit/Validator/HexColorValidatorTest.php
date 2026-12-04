<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    HexColor,
    HexColorValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<HexColorValidator> */
final class HexColorValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new HexColor);
        $this->assertNoViolation();
    }

    public function testEmptyStringPassesSilently(): void
    {
        $this->validator->validate('', new HexColor);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidValuesCases')]
    public function testValidValues(string $value): void
    {
        $this->validator->validate($value, new HexColor);
        $this->assertNoViolation();
    }

    #[DataProvider('provideInvalidValuesCases')]
    public function testInvalidValues(string $value): void
    {
        $this->validator->validate($value, new HexColor);
        $this->buildViolation('Value "{{ value }}" is not a valid hex color (e.g. #1A2B3C or #FFF).')
            ->setParameter('{{ value }}', $value)
            ->assertRaised();
    }

    public function testShortFormDisabled(): void
    {
        $this->validator->validate('#abc', new HexColor(allowShort: false));
        $this->buildViolation('Value "{{ value }}" is not a valid hex color (e.g. #1A2B3C or #FFF).')
            ->setParameter('{{ value }}', '#abc')
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new HexColor);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('#fff', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidValuesCases(): Generator
    {
        yield ['#000000'];
        yield ['#FFFFFF'];
        yield ['#1A2B3C'];
        yield ['#abc'];
        yield ['#ABCDEF'];
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideInvalidValuesCases(): Generator
    {
        yield ['000000']; // missing #
        yield ['#GGG'];   // non-hex
        yield ['#12'];    // too short
        yield ['#1234567']; // too long
        yield ['blue'];
    }

    protected function createValidator(): HexColorValidator
    {
        return new HexColorValidator;
    }
}
