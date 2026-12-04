<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\EventListener\SoftDeletableListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable\FixtureSoftDeletable;
use DateTimeImmutable;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\{
    EntityManagerInterface,
    UnitOfWork
};
use Doctrine\ORM\Mapping\ClassMetadata;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;

final class SoftDeletableListenerTest extends TestCase
{
    public function testSetsDeletedAtForSoftDeletableEntity(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 09:00:00'));
        $entity = new FixtureSoftDeletable;

        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getScheduledEntityDeletions')->willReturn([$entity]);
        $uow->expects(self::once())->method('propertyChanged');
        $uow->expects(self::once())->method('scheduleExtraUpdate');

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getUnitOfWork')->willReturn($uow);
        $em->method('getClassMetadata')->willReturn($this->createStub(ClassMetadata::class));

        (new SoftDeletableListener(null, $clock))->onFlush(new OnFlushEventArgs($em));

        self::assertEquals(new DateTimeImmutable('2026-04-25 09:00:00'), $entity->getDeletedAt());
    }

    public function testSkipsAlreadyDeleted(): void
    {
        $entity = new FixtureSoftDeletable;
        $entity->setDeletedAt(new DateTimeImmutable('2020-01-01'));

        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getScheduledEntityDeletions')->willReturn([$entity]);
        $uow->expects(self::never())->method('propertyChanged');

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getUnitOfWork')->willReturn($uow);

        (new SoftDeletableListener)->onFlush(new OnFlushEventArgs($em));

        self::assertEquals(new DateTimeImmutable('2020-01-01'), $entity->getDeletedAt());
    }

    public function testSkipsUnmarkedEntity(): void
    {
        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getScheduledEntityDeletions')->willReturn([new FixturePlain]);
        $uow->expects(self::never())->method('propertyChanged');

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getUnitOfWork')->willReturn($uow);

        (new SoftDeletableListener)->onFlush(new OnFlushEventArgs($em));
    }
}
