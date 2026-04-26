<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait ApprovedTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $approved = false;

    public function isApproved(): bool
    {
        return $this->approved;
    }

    public function setApproved(bool $approved): static
    {
        $this->approved = $approved;

        return $this;
    }

    public function toggleApproved(): static
    {
        $this->approved = !$this->approved;

        return $this;
    }
}
