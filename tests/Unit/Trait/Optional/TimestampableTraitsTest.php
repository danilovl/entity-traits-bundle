<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\{
    ApprovedAtTrait,
    ArchivedAtTrait,
    ConfirmedAtTrait,
    CreatedAtTrait,
    DeletedAtTrait,
    EndAtTrait,
    ExpiresAtTrait,
    LastLoginAtTrait,
    LockedAtTrait,
    PublishedAtTrait,
    StartAtTrait,
    UpdatedAtTrait
};
use DateTimeImmutable;
use PHPUnit\Framework\TestCase;

final class TimestampableTraitsTest extends TestCase
{
    public function testApprovedFlow(): void
    {
        $entity = new class() {
            use ApprovedAtTrait;
        };
        self::assertFalse($entity->isApproved());
        $entity->approve();
        self::assertTrue($entity->isApproved());
        $entity->disapprove();
        self::assertFalse($entity->isApproved());
    }

    public function testArchivedFlow(): void
    {
        $entity = new class() {
            use ArchivedAtTrait;
        };
        self::assertFalse($entity->isArchived());
        $entity->archive();
        self::assertTrue($entity->isArchived());
        $entity->unarchive();
        self::assertFalse($entity->isArchived());
    }

    public function testConfirmedFlow(): void
    {
        $entity = new class() {
            use ConfirmedAtTrait;
        };
        self::assertFalse($entity->isConfirmed());
        $entity->confirm();
        self::assertTrue($entity->isConfirmed());
    }

    public function testDeletedFlow(): void
    {
        $entity = new class() {
            use DeletedAtTrait;
        };
        self::assertFalse($entity->isDeleted());
        $entity->delete();
        self::assertTrue($entity->isDeleted());
        $entity->restore();
        self::assertFalse($entity->isDeleted());
    }

    public function testLockedFlow(): void
    {
        $entity = new class() {
            use LockedAtTrait;
        };
        self::assertFalse($entity->isLocked());
        $entity->lock();
        self::assertTrue($entity->isLocked());
        $entity->unlock();
        self::assertFalse($entity->isLocked());
    }

    public function testPublishedFlow(): void
    {
        $entity = new class() {
            use PublishedAtTrait;
        };
        self::assertFalse($entity->isPublished());
        $entity->publish();
        self::assertTrue($entity->isPublished());
        $entity->unpublish();
        self::assertFalse($entity->isPublished());
    }

    public function testPublishedFutureNotYetPublished(): void
    {
        $entity = new class() {
            use PublishedAtTrait;
        };
        $entity->setPublishedAt(new DateTimeImmutable('+1 day'));
        self::assertFalse($entity->isPublished());
    }

    public function testExpiresLogic(): void
    {
        $entity = new class() {
            use ExpiresAtTrait;
        };
        self::assertFalse($entity->isExpired());

        $entity->setExpiresAt(new DateTimeImmutable('-1 day'));
        self::assertTrue($entity->isExpired());

        $entity->setExpiresAt(new DateTimeImmutable('+1 day'));
        self::assertFalse($entity->isExpired());
    }

    public function testCreatedAndUpdatedAt(): void
    {
        $entity = new class() {
            use CreatedAtTrait;
        };
        $now = new DateTimeImmutable;
        $entity->setCreatedAt($now);
        self::assertSame($now, $entity->getCreatedAt());

        $u = new class() {
            use UpdatedAtTrait;
        };
        $u->setUpdatedAt($now);
        self::assertSame($now, $u->getUpdatedAt());
    }

    public function testStartEndLastLogin(): void
    {
        $now = new DateTimeImmutable;
        $start = new class() {
            use StartAtTrait;
        };
        $start->setStartAt($now);
        self::assertSame($now, $start->getStartAt());

        $end = new class() {
            use EndAtTrait;
        };
        $end->setEndAt($now);
        self::assertSame($now, $end->getEndAt());

        $login = new class() {
            use LastLoginAtTrait;
        };
        $login->setLastLoginAt($now);
        self::assertSame($now, $login->getLastLoginAt());
    }
}
