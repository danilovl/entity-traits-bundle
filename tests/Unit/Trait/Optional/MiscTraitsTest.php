<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Misc\{
    ChecksumTrait,
    ColorTrait,
    HashTrait,
    IconTrait,
    MetadataTrait,
    SortKeyTrait,
    TagsTrait,
    TokenTrait
};
use PHPUnit\Framework\TestCase;

final class MiscTraitsTest extends TestCase
{
    public function testMetadataValues(): void
    {
        $entity = new class() {
            use MetadataTrait;
        };

        self::assertNull($entity->getMetadata());
        self::assertNull($entity->getMetadataValue('foo'));
        self::assertSame('default', $entity->getMetadataValue('foo', 'default'));

        $entity->setMetadataValue('foo', 'bar');
        self::assertSame('bar', $entity->getMetadataValue('foo'));
        self::assertSame(['foo' => 'bar'], $entity->getMetadata());
    }

    public function testMetadataReplace(): void
    {
        $entity = new class() {
            use MetadataTrait;
        };
        $entity->setMetadata(['a' => 1, 'b' => 2]);

        self::assertSame(2, $entity->getMetadataValue('b'));
    }

    public function testTagsAddRemoveHas(): void
    {
        $entity = new class() {
            use TagsTrait;
        };
        $entity->setTags(['php']);

        self::assertTrue($entity->hasTag('php'));
        self::assertFalse($entity->hasTag('go'));

        $entity->addTag('symfony');
        $entity->addTag('symfony'); // dedupe
        self::assertSame(['php', 'symfony'], $entity->getTags());

        $entity->removeTag('php');
        self::assertSame(['symfony'], $entity->getTags());
    }

    public function testTagsSetterDedupes(): void
    {
        $entity = new class() {
            use TagsTrait;
        };
        $entity->setTags(['a', 'b', 'a']);

        self::assertSame(['a', 'b'], $entity->getTags());
    }

    public function testColorHashIconChecksum(): void
    {
        $color = new class() {
            use ColorTrait;
        };
        $color->setColor('#fff');
        self::assertSame('#fff', $color->getColor());

        $hash = new class() {
            use HashTrait;
        };
        $hash->setHash('abc');
        self::assertSame('abc', $hash->getHash());

        $icon = new class() {
            use IconTrait;
        };
        $icon->setIcon('star');
        self::assertSame('star', $icon->getIcon());

        $checksum = new class() {
            use ChecksumTrait;
        };
        $checksum->setChecksum('xyz');
        self::assertSame('xyz', $checksum->getChecksum());
    }

    public function testSortKeyAndToken(): void
    {
        $sk = new class() {
            use SortKeyTrait;
        };
        $sk->setSortKey('aaa');
        self::assertSame('aaa', $sk->getSortKey());

        $token = new class() {
            use TokenTrait;
        };
        $token->setToken('t-1');
        self::assertSame('t-1', $token->getToken());
    }
}
