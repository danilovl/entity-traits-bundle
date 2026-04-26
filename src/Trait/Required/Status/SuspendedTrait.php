<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait SuspendedTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $suspended = false;

    public function isSuspended(): bool
    {
        return $this->suspended;
    }

    public function setSuspended(bool $suspended): static
    {
        $this->suspended = $suspended;

        return $this;
    }

    public function toggleSuspended(): static
    {
        $this->suspended = !$this->suspended;

        return $this;
    }
}
