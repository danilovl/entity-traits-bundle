<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Preset\{
    BlogPostTrait,
    EcommerceProductTrait,
    EventTrait,
    UserAccountTrait
};
use PHPUnit\Framework\TestCase;

/**
 * Preset traits compose other traits — verify the composition compiles and
 * exposes the unioned getter/setter surface.
 */
final class PresetTraitsTest extends TestCase
{
    public function testBlogPostExposesAllSubTraits(): void
    {
        $entity = new class() {
            use BlogPostTrait;
        };

        $entity->setTitle('Hello');
        $entity->setSlug('hello');
        $entity->setExcerpt('Intro');
        $entity->setContent('Body');
        $entity->setFeatured(true);

        self::assertSame('Hello', $entity->getTitle());
        self::assertSame('hello', $entity->getSlug());
        self::assertSame('Intro', $entity->getExcerpt());
        self::assertSame('Body', $entity->getContent());
        self::assertTrue($entity->isFeatured());
    }

    public function testEcommerceProductExposesAllSubTraits(): void
    {
        $entity = new class() {
            use EcommerceProductTrait;
        };

        $entity->setName('Widget');
        $entity->setSku('WGT-1');
        $entity->setPrice(1_999);
        $entity->setStock(50);
        $entity->setActive(true);

        self::assertSame('Widget', $entity->getName());
        self::assertSame('WGT-1', $entity->getSku());
        self::assertSame(1_999, $entity->getPrice());
        self::assertSame(50, $entity->getStock());
        self::assertTrue($entity->isActive());
    }

    public function testEventExposesAllSubTraits(): void
    {
        $entity = new class() {
            use EventTrait;
        };

        $entity->setName('Conference');
        $entity->setLatitude(52.52);
        $entity->setLongitude(13.4);

        self::assertSame('Conference', $entity->getName());
        self::assertTrue($entity->hasLocation());
    }

    public function testUserAccountExposesAllSubTraits(): void
    {
        $entity = new class() {
            use UserAccountTrait;
        };

        $entity->setEmail('user@example.com');
        $entity->setFirstName('Alice');
        $entity->setLastName('Smith');
        $entity->setEnabled(true);

        self::assertSame('user@example.com', $entity->getEmail());
        self::assertSame('Alice', $entity->getFirstName());
        self::assertSame('Smith', $entity->getLastName());
        self::assertTrue($entity->isEnabled());
    }
}
