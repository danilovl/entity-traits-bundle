<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

/**
 * Stores the user who created the entity.
 *
 * Pairs with BlameableListener which auto-fills it on prePersist.
 *
 * The relation targets Symfony's UserInterface — configure your concrete user
 * class via bundle config (entity_traits.blameable.user_class).
 */
trait CreatedByTrait
{
    #[ORM\ManyToOne(targetEntity: UserInterface::class)]
    #[ORM\JoinColumn(name: 'created_by_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    protected ?object $createdBy = null;

    public function getCreatedBy(): ?object
    {
        return $this->createdBy;
    }

    public function setCreatedBy(?object $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }
}
