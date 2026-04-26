<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface ProcessedAwareInterface
{
    public function isProcessed(): ?bool;

    public function setProcessed(?bool $processed): static;
}
