<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait DraftTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $draft = false;

    public function isDraft(): bool
    {
        return $this->draft;
    }

    public function setDraft(bool $draft): static
    {
        $this->draft = $draft;

        return $this;
    }

    public function toggleDraft(): static
    {
        $this->draft = !$this->draft;

        return $this;
    }
}
