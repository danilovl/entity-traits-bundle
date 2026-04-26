<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait VisibleTrait
{
    #[ORM\Column(nullable: true, options: ['default' => true])]
    protected ?bool $visible = null;

    public function isVisible(): ?bool
    {
        return $this->visible;
    }

    public function setVisible(?bool $visible): static
    {
        $this->visible = $visible;

        return $this;
    }

    public function toggleVisible(): static
    {
        $this->visible = !($this->visible ?? false);

        return $this;
    }
}
