<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface ArchivedAtAwareInterface
{
    public function getArchivedAt(): DateTimeImmutable;

    public function setArchivedAt(DateTimeImmutable $archivedAt): static;

    public function isArchived(): bool;

    public function archive(): static;

    public function unarchive(): static;
}
