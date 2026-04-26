<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

trait UpdatedByTrait
{
    #[ORM\ManyToOne(targetEntity: UserInterface::class)]
    #[ORM\JoinColumn(name: 'updated_by_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    protected ?object $updatedBy = null;

    public function getUpdatedBy(): ?object
    {
        return $this->updatedBy;
    }

    public function setUpdatedBy(?object $updatedBy): static
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
}
