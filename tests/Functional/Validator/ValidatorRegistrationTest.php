<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Functional\Validator;

use Danilovl\EntityTraitsBundle\Tests\Functional\AbstractFunctionalTestCase;
use PHPUnit\Framework\Attributes\{
    DataProvider};
use Danilovl\EntityTraitsBundle\Validator\{
    Barcode,
    BarcodeValidator,
    Country,
    CountryValidator,
    Currency,
    CurrencyValidator,
    HexColor,
    HexColorValidator,
    Iban,
    IbanValidator,
    Isbn,
    IsbnValidator,
    LatitudeRange,
    LatitudeRangeValidator,
    Locale,
    LocaleValidator,
    LongitudeRange,
    LongitudeRangeValidator,
    Timezone,
    TimezoneValidator,
    VatNumber,
    VatNumberValidator
};
use Symfony\Component\Validator\Validator\ValidatorInterface;

/**
 * Verifies that every Constraint declared by this bundle has its validator
 * registered in the container with the `validator.constraint_validator` tag,
 * and that the Validator service can resolve and run it end-to-end.
 */
final class ValidatorRegistrationTest extends AbstractFunctionalTestCase
{
    /**
     * @return iterable<array{class-string}>
     */
    public static function validatorServicesProvider(): iterable
    {
        yield [HexColorValidator::class];
        yield [LatitudeRangeValidator::class];
        yield [LongitudeRangeValidator::class];
        yield [IbanValidator::class];
        yield [VatNumberValidator::class];
        yield [IsbnValidator::class];
        yield [BarcodeValidator::class];
        yield [CurrencyValidator::class];
        yield [CountryValidator::class];
        yield [LocaleValidator::class];
        yield [TimezoneValidator::class];
    }

    /**
     * @param class-string $serviceId
     */
    #[DataProvider('validatorServicesProvider')]
    public function testValidatorServiceIsRegistered(string $serviceId): void
    {
        $container = self::bootBundleKernel();

        self::assertTrue($container->has($serviceId), $serviceId . ' is missing');
        self::assertInstanceOf($serviceId, $container->get($serviceId));
    }

    public function testValidatorPipelineDispatchesHexColorConstraint(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        $violations = $validator->validate('#1A2B3C', [new HexColor]);
        self::assertCount(0, $violations);

        $violations = $validator->validate('not-a-color', [new HexColor]);
        self::assertGreaterThan(0, $violations->count());
    }

    public function testValidatorPipelineDispatchesIbanConstraint(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        $violations = $validator->validate('DE89 3704 0044 0532 0130 00', [new Iban]);
        self::assertCount(0, $violations);

        $violations = $validator->validate('DE00 0000 0000 0000 0000 00', [new Iban]);
        self::assertGreaterThan(0, $violations->count());
    }

    public function testValidatorPipelineDispatchesIsbnConstraint(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        $violations = $validator->validate('978-3-16-148410-0', [new Isbn]);
        self::assertCount(0, $violations);

        $violations = $validator->validate('1234567890', [new Isbn]);
        self::assertGreaterThan(0, $violations->count());
    }

    public function testValidatorPipelineDispatchesBarcodeConstraint(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        $violations = $validator->validate('4006381333931', [new Barcode]);
        self::assertCount(0, $violations);
    }

    public function testValidatorPipelineDispatchesCurrencyCountryLocaleTimezone(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        self::assertCount(0, $validator->validate('EUR', [new Currency]));
        self::assertCount(0, $validator->validate('DE', [new Country]));
        self::assertCount(0, $validator->validate('en_US', [new Locale]));
        self::assertCount(0, $validator->validate('UTC', [new Timezone]));

        self::assertGreaterThan(0, $validator->validate('XYZ', [new Currency])->count());
        self::assertGreaterThan(0, $validator->validate('XX', [new Country])->count());
    }

    public function testValidatorPipelineDispatchesGeoConstraints(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        self::assertCount(0, $validator->validate(45.0, [new LatitudeRange]));
        self::assertGreaterThan(0, $validator->validate(91.0, [new LatitudeRange])->count());

        self::assertCount(0, $validator->validate(150.0, [new LongitudeRange]));
        self::assertGreaterThan(0, $validator->validate(181.0, [new LongitudeRange])->count());
    }

    public function testValidatorPipelineDispatchesVatNumberConstraint(): void
    {
        $container = self::bootBundleKernel();
        /** @var ValidatorInterface $validator */
        $validator = $container->get(ValidatorInterface::class);

        self::assertCount(0, $validator->validate('DE123456789', [new VatNumber]));
        self::assertGreaterThan(0, $validator->validate('ZZ123456789', [new VatNumber])->count());
    }
}
