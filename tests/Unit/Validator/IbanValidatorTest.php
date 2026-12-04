<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Iban,
    IbanValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<IbanValidator> */
final class IbanValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Iban);
        $this->assertNoViolation();
    }

    public function testEmptyStringPassesSilently(): void
    {
        $this->validator->validate('', new Iban);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidIbansCases')]
    public function testValidIbans(string $iban): void
    {
        $this->validator->validate($iban, new Iban);
        $this->assertNoViolation();
    }

    #[DataProvider('provideInvalidIbansCases')]
    public function testInvalidIbans(string $iban): void
    {
        $this->validator->validate($iban, new Iban);
        $this->buildViolation('Value "{{ value }}" is not a valid IBAN.')
            ->setParameter('{{ value }}', $iban)
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(123, new Iban);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('DE89370400440532013000', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidIbansCases(): Generator
    {
        yield ['DE89 3704 0044 0532 0130 00'];
        yield ['GB82WEST12345698765432'];
        yield ['FR1420041010050500013M02606'];
        yield ['NL91ABNA0417164300'];
        yield ['BE68539007547034'];
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideInvalidIbansCases(): Generator
    {
        yield ['DE00 0000 0000 0000 0000 00']; // wrong checksum
        yield ['XX12345']; // too short
        yield ['1234567890']; // no country prefix
        yield ['DE89-3704-0044']; // bad format
    }

    protected function createValidator(): IbanValidator
    {
        return new IbanValidator;
    }
}
