<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait PinnedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $pinned = null;

    public function isPinned(): ?bool
    {
        return $this->pinned;
    }

    public function setPinned(?bool $pinned): static
    {
        $this->pinned = $pinned;

        return $this;
    }

    public function togglePinned(): static
    {
        $this->pinned = !($this->pinned ?? false);

        return $this;
    }
}
