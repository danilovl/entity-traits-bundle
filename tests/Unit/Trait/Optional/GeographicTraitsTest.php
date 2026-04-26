<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Geographic\{
    CountryTrait,
    CurrencyTrait,
    LocaleTrait,
    LocationTrait,
    TimezoneTrait
};
use PHPUnit\Framework\TestCase;

final class GeographicTraitsTest extends TestCase
{
    public function testCountry(): void
    {
        $entity = new class() {
            use CountryTrait;
        };
        $entity->setCountry('DE');
        self::assertSame('DE', $entity->getCountry());
    }

    public function testCurrency(): void
    {
        $entity = new class() {
            use CurrencyTrait;
        };
        $entity->setCurrency('USD');
        self::assertSame('USD', $entity->getCurrency());
    }

    public function testLocale(): void
    {
        $entity = new class() {
            use LocaleTrait;
        };
        $entity->setLocale('en_GB');
        self::assertSame('en_GB', $entity->getLocale());
    }

    public function testTimezone(): void
    {
        $entity = new class() {
            use TimezoneTrait;
        };
        $entity->setTimezone('Europe/Berlin');
        self::assertSame('Europe/Berlin', $entity->getTimezone());
    }

    public function testLocationHelpers(): void
    {
        $entity = new class() {
            use LocationTrait;
        };
        self::assertFalse($entity->hasLocation());

        $entity->setLatitude(52.52);
        self::assertFalse($entity->hasLocation());

        $entity->setLongitude(13.4);
        self::assertTrue($entity->hasLocation());
    }
}
