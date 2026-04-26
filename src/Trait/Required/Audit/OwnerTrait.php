<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

trait OwnerTrait
{
    #[ORM\ManyToOne(targetEntity: UserInterface::class)]
    #[ORM\JoinColumn(name: 'owner_id', referencedColumnName: 'id', nullable: false, onDelete: 'CASCADE')]
    protected object $owner;

    public function getOwner(): object
    {
        return $this->owner;
    }

    public function setOwner(object $owner): static
    {
        $this->owner = $owner;

        return $this;
    }
}
