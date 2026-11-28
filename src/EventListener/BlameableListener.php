<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Audit\{
    CreatedByAwareInterface as CreatedByAwareOptional,
    CreatedByStringAwareInterface as CreatedByStringAwareOptional,
    UpdatedByAwareInterface as UpdatedByAwareOptional,
    UpdatedByStringAwareInterface as UpdatedByStringAwareOptional
};
use Danilovl\EntityTraitsBundle\Contract\Required\Audit\{
    CreatedByAwareInterface as CreatedByAwareRequired,
    CreatedByStringAwareInterface as CreatedByStringAwareRequired,
    UpdatedByAwareInterface as UpdatedByAwareRequired,
    UpdatedByStringAwareInterface as UpdatedByStringAwareRequired
};
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use Error;
use Symfony\Bundle\SecurityBundle\Security;
use Symfony\Component\Security\Core\User\UserInterface;

final readonly class BlameableListener
{
    private string $userClass;

    private bool $useUsernameString;

    public function __construct(
        EntityTraitsConfig $config,
        private ?Security $security = null,
    ) {
        $this->userClass = $config->blameableUserClass;
        $this->useUsernameString = $config->blameableUseUsernameString;
    }

    public function isUseUsernameString(): bool
    {
        return $this->useUsernameString;
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();
        $user = $this->resolveUser();

        if ($user === null) {
            return;
        }

        if ($this->useUsernameString) {
            $identifier = $user->getUserIdentifier();

            if ($entity instanceof CreatedByStringAwareOptional || $entity instanceof CreatedByStringAwareRequired) {
                $hasCreatedByString = $this->hasCreatedByString($entity);
                if (!$hasCreatedByString) {
                    $entity->setCreatedBy($identifier);
                }
            }

            if ($entity instanceof UpdatedByStringAwareOptional || $entity instanceof UpdatedByStringAwareRequired) {
                $hasUpdatedByString = $this->hasUpdatedByString($entity);
                if (!$hasUpdatedByString) {
                    $entity->setUpdatedBy($identifier);
                }
            }

            return;
        }

        if ($entity instanceof CreatedByAwareOptional || $entity instanceof CreatedByAwareRequired) {
            $hasCreatedBy = $this->hasCreatedBy($entity);
            if (!$hasCreatedBy) {
                $entity->setCreatedBy($user);
            }
        }

        if ($entity instanceof UpdatedByAwareOptional || $entity instanceof UpdatedByAwareRequired) {
            $hasUpdatedBy = $this->hasUpdatedBy($entity);
            if (!$hasUpdatedBy) {
                $entity->setUpdatedBy($user);
            }
        }
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function preUpdate(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();
        $user = $this->resolveUser();

        if ($user === null) {
            return;
        }

        if ($this->useUsernameString) {
            $identifier = $user->getUserIdentifier();

            if ($entity instanceof UpdatedByStringAwareOptional || $entity instanceof UpdatedByStringAwareRequired) {
                $entity->setUpdatedBy($identifier);
            }

            return;
        }

        if ($entity instanceof UpdatedByAwareOptional || $entity instanceof UpdatedByAwareRequired) {
            $entity->setUpdatedBy($user);
        }
    }

    private function resolveUser(): ?UserInterface
    {
        if ($this->security === null) {
            return null;
        }

        $user = $this->security->getUser();

        if ($user === null) {
            return null;
        }

        if ($this->userClass !== '' && !($user instanceof $this->userClass)) {
            return null;
        }

        return $user;
    }

    private function hasCreatedBy(CreatedByAwareOptional|CreatedByAwareRequired $entity): bool
    {
        try {
            return $entity->getCreatedBy() !== null;
        } catch (Error) {
            return false;
        }
    }

    private function hasUpdatedBy(UpdatedByAwareOptional|UpdatedByAwareRequired $entity): bool
    {
        try {
            return $entity->getUpdatedBy() !== null;
        } catch (Error) {
            return false;
        }
    }

    private function hasCreatedByString(CreatedByStringAwareOptional|CreatedByStringAwareRequired $entity): bool
    {
        try {
            return $entity->getCreatedBy() !== null && $entity->getCreatedBy() !== '';
        } catch (Error) {
            return false;
        }
    }

    private function hasUpdatedByString(UpdatedByStringAwareOptional|UpdatedByStringAwareRequired $entity): bool
    {
        try {
            return $entity->getUpdatedBy() !== null && $entity->getUpdatedBy() !== '';
        } catch (Error) {
            return false;
        }
    }
}
