<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\EventListener\RevisionListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Versioning\FixtureRevisionable;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Doctrine\ORM\{
    EntityManagerInterface,
    UnitOfWork
};
use Doctrine\ORM\Mapping\ClassMetadata;
use PHPUnit\Framework\TestCase;

final class RevisionListenerTest extends TestCase
{
    public function testIncrementsRevisionForUpdates(): void
    {
        $entity = new FixtureRevisionable;
        $entity->setRevision(5);

        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getScheduledEntityUpdates')->willReturn([$entity]);
        $uow->expects(self::once())
            ->method('propertyChanged')
            ->with($entity, 'revision', 5, 6);
        $uow->expects(self::once())->method('recomputeSingleEntityChangeSet');

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getUnitOfWork')->willReturn($uow);
        $em->method('getClassMetadata')->willReturn(new ClassMetadata(FixtureRevisionable::class));

        (new RevisionListener)->onFlush(new OnFlushEventArgs($em));

        self::assertSame(6, $entity->getRevision());
    }

    public function testIgnoresNonRevisionableEntity(): void
    {
        $uow = $this->createMock(UnitOfWork::class);
        $uow->method('getScheduledEntityUpdates')->willReturn([new FixturePlain]);
        $uow->expects(self::never())->method('propertyChanged');

        $em = $this->createStub(EntityManagerInterface::class);
        $em->method('getUnitOfWork')->willReturn($uow);

        (new RevisionListener)->onFlush(new OnFlushEventArgs($em));
    }
}
