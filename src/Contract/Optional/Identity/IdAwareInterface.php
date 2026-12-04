<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Identity;

use Symfony\Component\Uid\{
    Ulid,
    Uuid
};

interface IdAwareInterface
{
    /**
     * Returns the primary identifier.
     *
     * Concrete return type depends on the chosen strategy:
     *   - int for IdTrait
     *   - \Symfony\Component\Uid\Uuid for UuidTrait
     *   - \Symfony\Component\Uid\Ulid for UlidTrait
     */
    public function getId(): int|Uuid|Ulid|null;

    /**
     * True until the entity has been persisted (i.e. id is not yet assigned).
     */
    public function isNew(): bool;
}
