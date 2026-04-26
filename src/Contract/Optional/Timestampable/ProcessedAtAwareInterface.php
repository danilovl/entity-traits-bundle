<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface ProcessedAtAwareInterface
{
    public function getProcessedAt(): ?DateTimeImmutable;

    public function setProcessedAt(?DateTimeImmutable $processedAt): static;
}
