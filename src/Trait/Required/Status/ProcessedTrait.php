<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait ProcessedTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $processed = false;

    public function isProcessed(): bool
    {
        return $this->processed;
    }

    public function setProcessed(bool $processed): static
    {
        $this->processed = $processed;

        return $this;
    }

    public function toggleProcessed(): static
    {
        $this->processed = !$this->processed;

        return $this;
    }
}
