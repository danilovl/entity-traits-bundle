<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Integration;

use DateTimeImmutable;

interface ImportedAtAwareInterface
{
    public function getImportedAt(): ?DateTimeImmutable;

    public function setImportedAt(?DateTimeImmutable $importedAt): static;
}
