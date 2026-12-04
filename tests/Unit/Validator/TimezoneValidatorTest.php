<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Symfony\Component\Validator\Constraints\NotBlank;
use Danilovl\EntityTraitsBundle\Validator\{
    Timezone,
    TimezoneValidator
};
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<TimezoneValidator> */
final class TimezoneValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Timezone);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidTimezoneCases')]
    public function testValidTimezone(string $tz): void
    {
        $this->validator->validate($tz, new Timezone);
        $this->assertNoViolation();
    }

    public function testInvalidTimezone(): void
    {
        $this->validator->validate('Mars/Olympus', new Timezone);
        $this->buildViolation('Value "{{ value }}" is not a valid IANA timezone identifier.')
            ->setParameter('{{ value }}', 'Mars/Olympus')
            ->assertRaised();
    }

    public function testCaseSensitive(): void
    {
        $this->validator->validate('utc', new Timezone);
        $this->buildViolation('Value "{{ value }}" is not a valid IANA timezone identifier.')
            ->setParameter('{{ value }}', 'utc')
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Timezone);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('UTC', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidTimezoneCases(): Generator
    {
        yield ['UTC'];
        yield ['Europe/Berlin'];
        yield ['America/New_York'];
        yield ['Asia/Tokyo'];
    }

    protected function createValidator(): TimezoneValidator
    {
        return new TimezoneValidator;
    }
}
