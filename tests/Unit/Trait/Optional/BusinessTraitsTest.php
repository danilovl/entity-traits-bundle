<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Business\{
    BarcodeTrait,
    DimensionsTrait,
    DiscountTrait,
    IsbnTrait,
    PriceTrait,
    SkuTrait,
    StockTrait,
    TaxRateTrait,
    VatNumberTrait,
    WeightTrait
};
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class BusinessTraitsTest extends TestCase
{
    public function testPriceSetter(): void
    {
        $entity = new class() {
            use PriceTrait;
        };
        $entity->setPrice(999);

        self::assertSame(999, $entity->getPrice());
    }

    public function testSku(): void
    {
        $entity = new class() {
            use SkuTrait;
        };
        $entity->setSku('ABC-123');

        self::assertSame('ABC-123', $entity->getSku());
    }

    public function testStockHelpers(): void
    {
        $entity = new class() {
            use StockTrait;
        };
        $entity->setStock(10);
        $entity->setStockAlert(5);

        self::assertTrue($entity->isInStock());
        self::assertFalse($entity->isLowStock());

        $entity->setStock(3);
        self::assertTrue($entity->isLowStock());

        $entity->setStock(0);
        self::assertFalse($entity->isInStock());
    }

    public function testStockNoAlertNeverLow(): void
    {
        $entity = new class() {
            use StockTrait;
        };
        $entity->setStock(1);

        self::assertFalse($entity->isLowStock());
    }

    public function testDiscountActiveHelper(): void
    {
        $entity = new class() {
            use DiscountTrait;
        };
        self::assertFalse($entity->isDiscountActive());

        $entity->setDiscount(10);
        self::assertTrue($entity->isDiscountActive());

        $entity->setDiscountUntil(new DateTimeImmutable('-1 day'));
        self::assertFalse($entity->isDiscountActive());

        $entity->setDiscountUntil(new DateTimeImmutable('+1 day'));
        self::assertTrue($entity->isDiscountActive());

        $entity->setDiscount(0);
        self::assertFalse($entity->isDiscountActive());
    }

    public function testDimensions(): void
    {
        $entity = new class() {
            use DimensionsTrait;
        };
        $entity->setWidth(10.0);
        $entity->setHeight(20.0);
        $entity->setDepth(5.0);

        self::assertSame(10.0, $entity->getWidth());
        self::assertSame(20.0, $entity->getHeight());
        self::assertSame(5.0, $entity->getDepth());
    }

    public function testWeight(): void
    {
        $entity = new class() {
            use WeightTrait;
        };
        $entity->setWeight(1.5);

        self::assertSame(1.5, $entity->getWeight());
    }

    public function testTaxRate(): void
    {
        $entity = new class() {
            use TaxRateTrait;
        };
        $entity->setTaxRate(19.5);

        self::assertSame(19.5, $entity->getTaxRate());
    }

    public function testVatNumber(): void
    {
        $entity = new class() {
            use VatNumberTrait;
        };
        $entity->setVatNumber('DE123456789');

        self::assertSame('DE123456789', $entity->getVatNumber());
    }

    public function testIsbn(): void
    {
        $entity = new class() {
            use IsbnTrait;
        };
        $entity->setIsbn('978-3-16-148410-0');

        self::assertSame('978-3-16-148410-0', $entity->getIsbn());
    }

    public function testBarcode(): void
    {
        $entity = new class() {
            use BarcodeTrait;
        };
        $entity->setBarcode('4006381333931');

        self::assertSame('4006381333931', $entity->getBarcode());
    }
}
