<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\{
    CanonicalUrlTrait,
    MetaTrait,
    OgMetaTrait,
    RobotsTrait,
    SlugTrait
};
use PHPUnit\Framework\TestCase;

final class SeoTraitsTest extends TestCase
{
    public function testSlug(): void
    {
        $entity = new class() {
            use SlugTrait;
        };
        $entity->setSlug('my-slug');
        self::assertSame('my-slug', $entity->getSlug());
    }

    public function testCanonicalUrl(): void
    {
        $entity = new class() {
            use CanonicalUrlTrait;
        };
        $entity->setCanonicalUrl('https://example.com/page');
        self::assertSame('https://example.com/page', $entity->getCanonicalUrl());
    }

    public function testMeta(): void
    {
        $entity = new class() {
            use MetaTrait;
        };
        $entity->setMetaTitle('T');
        $entity->setMetaDescription('D');
        $entity->setMetaKeywords('a, b');

        self::assertSame('T', $entity->getMetaTitle());
        self::assertSame('D', $entity->getMetaDescription());
        self::assertSame('a, b', $entity->getMetaKeywords());
    }

    public function testOgMeta(): void
    {
        $entity = new class() {
            use OgMetaTrait;
        };
        $entity->setOgTitle('OG');
        $entity->setOgDescription('OD');
        $entity->setOgImage('og.png');

        self::assertSame('OG', $entity->getOgTitle());
        self::assertSame('OD', $entity->getOgDescription());
        self::assertSame('og.png', $entity->getOgImage());
    }

    public function testRobots(): void
    {
        $entity = new class() {
            use RobotsTrait;
        };
        $entity->setRobots('index, follow');
        self::assertSame('index, follow', $entity->getRobots());
    }
}
