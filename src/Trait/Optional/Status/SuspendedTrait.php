<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait SuspendedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $suspended = null;

    public function isSuspended(): ?bool
    {
        return $this->suspended;
    }

    public function setSuspended(?bool $suspended): static
    {
        $this->suspended = $suspended;

        return $this;
    }

    public function toggleSuspended(): static
    {
        $this->suspended = !($this->suspended ?? false);

        return $this;
    }
}
