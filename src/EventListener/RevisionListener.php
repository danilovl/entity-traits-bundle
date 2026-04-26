<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Versioning\RevisionAwareInterface as RevisionAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Versioning\RevisionAwareInterface as RevisionAwareRequired;
use Doctrine\ORM\Event\OnFlushEventArgs;
use Error;

/**
 * Increments the `revision` counter on every entity update for entities using
 * RevisionTrait. Distinct from VersionTrait (Doctrine optimistic locking) — this
 * one is a pure audit counter.
 */
final class RevisionListener
{
    public function onFlush(OnFlushEventArgs $args): void
    {
        $em = $args->getObjectManager();
        $uow = $em->getUnitOfWork();

        foreach ($uow->getScheduledEntityUpdates() as $entity) {
            if (!$entity instanceof RevisionAwareOptional && !$entity instanceof RevisionAwareRequired) {
                continue;
            }

            try {
                $oldValue = $entity->getRevision();
            } catch (Error) {
                $oldValue = 0;
            }

            $entity->incrementRevision();
            $newValue = $entity->getRevision();

            $classMetadata = $em->getClassMetadata($entity::class);
            $uow->propertyChanged($entity, 'revision', $oldValue, $newValue);
            $uow->recomputeSingleEntityChangeSet($classMetadata, $entity);
        }
    }
}
