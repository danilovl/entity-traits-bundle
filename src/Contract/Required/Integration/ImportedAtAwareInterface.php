<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Integration;

use DateTimeImmutable;

interface ImportedAtAwareInterface
{
    public function getImportedAt(): DateTimeImmutable;

    public function setImportedAt(DateTimeImmutable $importedAt): static;
}
