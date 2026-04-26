<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface NotesAwareInterface
{
    public function getNotes(): ?string;

    public function setNotes(?string $notes): static;
}
