<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Audit\DeletedByAwareInterface as DeletedByAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\SoftDeletableInterface as SoftDeletableOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Audit\DeletedByAwareInterface as DeletedByAwareRequired;
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\SoftDeletableInterface as SoftDeletableRequired;
use DateTimeImmutable;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Psr\Clock\ClockInterface;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Clock\Clock;

/**
 * Intercepts entity deletions of objects implementing SoftDeletableInterface
 * and turns them into UPDATE deleted_at = NOW() instead.
 *
 * Also populates DeletedByAwareInterface fields when the entity implements it.
 *
 * onFlush is the canonical Doctrine hook for this. preRemove cannot cancel
 * the deletion reliably across Doctrine versions.
 */
final readonly class SoftDeletableListener
{
    private ClockInterface $clock;

    public function __construct(
        private ?Security $security = null,
        ?ClockInterface $clock = null,
    ) {
        $this->clock = $clock ?? new Clock;
    }

    public function onFlush(OnFlushEventArgs $args): void
    {
        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();
        $now = DateTimeImmutable::createFromInterface($this->clock->now());
        $user = $this->security?->getUser();

        foreach ($uow->getScheduledEntityDeletions() as $entity) {
            if (!$entity instanceof SoftDeletableOptional && !$entity instanceof SoftDeletableRequired) {
                continue;
            }

            if ($entity->isDeleted()) {
                continue;
            }

            $em->persist($entity);
            $entity->setDeletedAt($now);

            $classMetadata = $em->getClassMetadata($entity::class);
            $classMetadata->setFieldValue($entity, 'deletedAt', $now);

            $uow->propertyChanged($entity, 'deletedAt', null, $now);
            $uow->scheduleExtraUpdate($entity, [
                'deletedAt' => [null, $now],
            ]);

            if (
                $user !== null
                && ($entity instanceof DeletedByAwareOptional || $entity instanceof DeletedByAwareRequired)
            ) {
                $entity->setDeletedBy($user);
                $classMetadata->setFieldValue($entity, 'deletedBy', $user);
                $uow->propertyChanged($entity, 'deletedBy', null, $user);
                $uow->scheduleExtraUpdate($entity, [
                    'deletedBy' => [null, $user],
                ]);
            }
        }
    }
}
