<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait VisibleTrait
{
    #[ORM\Column(nullable: false, options: ['default' => true])]
    protected bool $visible = true;

    public function isVisible(): bool
    {
        return $this->visible;
    }

    public function setVisible(bool $visible): static
    {
        $this->visible = $visible;

        return $this;
    }

    public function toggleVisible(): static
    {
        $this->visible = !$this->visible;

        return $this;
    }
}
