<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\TimestampableListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable\FixtureTimestampable;
use DateTimeImmutable;
use DateTimeZone;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use DateTimeInterface;

final class TimestampableListenerTest extends TestCase
{
    public function testPrePersistSetsBothCreatedAndUpdated(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')));
        $listener = new TimestampableListener($this->config(), $clock);
        $entity = new FixtureTimestampable;

        $listener->prePersist($this->args($entity));

        self::assertEquals(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')), $entity->getCreatedAt());
        self::assertEquals(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')), $entity->getUpdatedAt());
    }

    public function testPrePersistKeepsExistingCreatedAt(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')));
        $listener = new TimestampableListener($this->config(), $clock);
        $entity = new FixtureTimestampable;
        $entity->setCreatedAt(new DateTimeImmutable('2020-01-01 00:00:00', new DateTimeZone('UTC')));

        $listener->prePersist($this->args($entity));

        self::assertEquals(new DateTimeImmutable('2020-01-01 00:00:00', new DateTimeZone('UTC')), $entity->getCreatedAt());
    }

    public function testPreUpdateSetsUpdatedAtOnly(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')));
        $listener = new TimestampableListener($this->config(), $clock);
        $entity = new FixtureTimestampable;
        $entity->setCreatedAt(new DateTimeImmutable('2020-01-01 00:00:00', new DateTimeZone('UTC')));

        $listener->preUpdate($this->args($entity));

        self::assertEquals(new DateTimeImmutable('2020-01-01 00:00:00', new DateTimeZone('UTC')), $entity->getCreatedAt());
        self::assertEquals(new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC')), $entity->getUpdatedAt());
    }

    public function testTimestampsAreInConfiguredTimezone(): void
    {
        $utcTime = new DateTimeImmutable('2026-04-25 10:00:00', new DateTimeZone('UTC'));
        $clock = new MockClock($utcTime);
        $config = new EntityTraitsConfig('', 'name', 500, 0, true, false, 'int', 'Europe/Berlin');
        $listener = new TimestampableListener($config, $clock);
        $entity = new FixtureTimestampable;

        $listener->prePersist($this->args($entity));

        $createdAt = $entity->getCreatedAt();
        self::assertNotNull($createdAt);
        self::assertSame('Europe/Berlin', $createdAt->getTimezone()->getName());
        // Berlin is UTC+2 in summer — same instant, different offset
        self::assertSame('2026-04-25T12:00:00+02:00', $createdAt->format(DateTimeInterface::ATOM));
    }

    public function testIgnoresUnmarkedEntity(): void
    {
        $listener = new TimestampableListener($this->config(), new MockClock);
        $listener->prePersist($this->args(new FixturePlain));
        $listener->preUpdate($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    private function config(string $timezone = 'UTC'): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true, false, 'int', $timezone);
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
