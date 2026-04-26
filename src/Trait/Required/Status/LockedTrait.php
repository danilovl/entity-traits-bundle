<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait LockedTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $locked = false;

    public function isLocked(): bool
    {
        return $this->locked;
    }

    public function setLocked(bool $locked): static
    {
        $this->locked = $locked;

        return $this;
    }

    public function toggleLocked(): static
    {
        $this->locked = !$this->locked;

        return $this;
    }
}
