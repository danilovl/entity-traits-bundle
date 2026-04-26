<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

trait DeletedByTrait
{
    #[ORM\ManyToOne(targetEntity: UserInterface::class)]
    #[ORM\JoinColumn(name: 'deleted_by_id', referencedColumnName: 'id', nullable: false, onDelete: 'SET NULL')]
    protected object $deletedBy;

    public function getDeletedBy(): object
    {
        return $this->deletedBy;
    }

    public function setDeletedBy(object $deletedBy): static
    {
        $this->deletedBy = $deletedBy;

        return $this;
    }
}
