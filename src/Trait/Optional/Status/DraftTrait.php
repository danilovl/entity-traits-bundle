<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait DraftTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $draft = null;

    public function isDraft(): ?bool
    {
        return $this->draft;
    }

    public function setDraft(?bool $draft): static
    {
        $this->draft = $draft;

        return $this;
    }

    public function toggleDraft(): static
    {
        $this->draft = !($this->draft ?? false);

        return $this;
    }
}
