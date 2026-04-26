<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Versioning;

interface RevisionAwareInterface
{
    public function getRevision(): ?int;

    public function setRevision(?int $revision): static;

    public function incrementRevision(): static;
}
