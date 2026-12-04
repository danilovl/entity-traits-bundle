<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Validator;

use Danilovl\EntityTraitsBundle\Validator\{
    Barcode,
    BarcodeValidator
};
use Symfony\Component\Validator\Constraints\NotBlank;
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};
use PHPUnit\Framework\Attributes\DataProvider;
use Symfony\Component\Validator\Test\ConstraintValidatorTestCase;
use Generator;

/** @extends ConstraintValidatorTestCase<BarcodeValidator> */
final class BarcodeValidatorTest extends ConstraintValidatorTestCase
{
    public function testNullPassesSilently(): void
    {
        $this->validator->validate(null, new Barcode);
        $this->assertNoViolation();
    }

    #[DataProvider('provideValidBarcodesCases')]
    public function testValidBarcodes(string $code): void
    {
        $this->validator->validate($code, new Barcode);
        $this->assertNoViolation();
    }

    public function testInvalidChecksum(): void
    {
        $this->validator->validate('4006381333930', new Barcode);
        $this->buildViolation('Value "{{ value }}" is not a valid {{ type }} barcode.')
            ->setParameter('{{ value }}', '4006381333930')
            ->setParameter('{{ type }}', 'ean8/ean13/upc_a/gtin14')
            ->assertRaised();
    }

    public function testNonNumericFails(): void
    {
        $this->validator->validate('ABC123', new Barcode);
        $this->buildViolation('Value "{{ value }}" is not a valid {{ type }} barcode.')
            ->setParameter('{{ value }}', 'ABC123')
            ->setParameter('{{ type }}', 'numeric')
            ->assertRaised();
    }

    public function testTypeRestriction(): void
    {
        // EAN-13 valid, but constraint only accepts EAN-8
        $this->validator->validate('4006381333931', new Barcode(types: [Barcode::TYPE_EAN8]));
        $this->buildViolation('Value "{{ value }}" is not a valid {{ type }} barcode.')
            ->setParameter('{{ value }}', '4006381333931')
            ->setParameter('{{ type }}', 'ean8')
            ->assertRaised();
    }

    public function testNonStringThrows(): void
    {
        $this->expectException(UnexpectedValueException::class);
        $this->validator->validate(12_345, new Barcode);
    }

    public function testWrongConstraintThrows(): void
    {
        $this->expectException(UnexpectedTypeException::class);
        $this->validator->validate('4006381333931', new NotBlank);
    }

    /**
     * @return Generator<array-key, array{string}>
     */
    public static function provideValidBarcodesCases(): Generator
    {
        yield 'EAN-8' => ['96385074'];
        yield 'EAN-13' => ['4006381333931'];
        yield 'UPC-A' => ['036000291452'];
        yield 'GTIN-14' => ['10614141000415'];
    }

    protected function createValidator(): BarcodeValidator
    {
        return new BarcodeValidator;
    }
}
