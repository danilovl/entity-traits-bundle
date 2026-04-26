<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait LockedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $locked = null;

    public function isLocked(): ?bool
    {
        return $this->locked;
    }

    public function setLocked(?bool $locked): static
    {
        $this->locked = $locked;

        return $this;
    }

    public function toggleLocked(): static
    {
        $this->locked = !($this->locked ?? false);

        return $this;
    }
}
