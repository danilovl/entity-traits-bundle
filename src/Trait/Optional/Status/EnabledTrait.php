<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait EnabledTrait
{
    #[ORM\Column(nullable: true, options: ['default' => true])]
    protected ?bool $enabled = null;

    public function isEnabled(): ?bool
    {
        return $this->enabled;
    }

    public function setEnabled(?bool $enabled): static
    {
        $this->enabled = $enabled;

        return $this;
    }

    public function toggleEnabled(): static
    {
        $this->enabled = !($this->enabled ?? false);

        return $this;
    }
}
