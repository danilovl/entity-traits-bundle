<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait ActiveTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $active = null;

    public function isActive(): ?bool
    {
        return $this->active;
    }

    public function setActive(?bool $active): static
    {
        $this->active = $active;

        return $this;
    }

    public function toggleActive(): static
    {
        $this->active = !($this->active ?? false);

        return $this;
    }
}
