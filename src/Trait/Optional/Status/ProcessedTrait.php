<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait ProcessedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $processed = null;

    public function isProcessed(): ?bool
    {
        return $this->processed;
    }

    public function setProcessed(?bool $processed): static
    {
        $this->processed = $processed;

        return $this;
    }

    public function toggleProcessed(): static
    {
        $this->processed = !($this->processed ?? false);

        return $this;
    }
}
