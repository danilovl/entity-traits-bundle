<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Tests\Fixtures\Audit\{
    FixtureBlameable,
    FixtureRequestContext
};
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Security\FixtureUser;
use Danilovl\EntityTraitsBundle\Trait\Optional\Audit\{
    AuthorTrait,
    DeletedByTrait,
    OwnerTrait
};
use PHPUnit\Framework\TestCase;

final class AuditTraitsTest extends TestCase
{
    public function testCreatedByDefaultsToNull(): void
    {
        $createdBy = (new FixtureBlameable)->getCreatedBy();
        self::assertNull($createdBy);
    }

    public function testUpdatedByDefaultsToNull(): void
    {
        $updatedBy = (new FixtureBlameable)->getUpdatedBy();
        self::assertNull($updatedBy);
    }

    public function testCreatedBySetter(): void
    {
        $entity = new FixtureBlameable;
        $user = new FixtureUser;

        self::assertSame($entity, $entity->setCreatedBy($user));
        self::assertSame($user, $entity->getCreatedBy());
    }

    public function testUpdatedBySetter(): void
    {
        $entity = new FixtureBlameable;
        $user = new FixtureUser;

        self::assertSame($entity, $entity->setUpdatedBy($user));
        self::assertSame($user, $entity->getUpdatedBy());
    }

    public function testIpAddressSetter(): void
    {
        $entity = new FixtureRequestContext;

        self::assertSame($entity, $entity->setIpAddress('192.0.2.1'));
        self::assertSame('192.0.2.1', $entity->getIpAddress());
    }

    public function testUserAgentSetter(): void
    {
        $entity = new FixtureRequestContext;
        $entity->setUserAgent('Bot/1.0');

        self::assertSame('Bot/1.0', $entity->getUserAgent());
    }

    public function testAuthorTrait(): void
    {
        $entity = new class() {
            use AuthorTrait;
        };
        $author = new FixtureUser;

        self::assertNull($entity->getAuthor());
        $entity->setAuthor($author);
        self::assertSame($author, $entity->getAuthor());
    }

    public function testOwnerTrait(): void
    {
        $entity = new class() {
            use OwnerTrait;
        };
        $owner = new FixtureUser;

        self::assertNull($entity->getOwner());
        $entity->setOwner($owner);
        self::assertSame($owner, $entity->getOwner());
    }

    public function testDeletedByTrait(): void
    {
        $entity = new class() {
            use DeletedByTrait;
        };
        $user = new FixtureUser;

        self::assertNull($entity->getDeletedBy());
        $entity->setDeletedBy($user);
        self::assertSame($user, $entity->getDeletedBy());
    }
}
