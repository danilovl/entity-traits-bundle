<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Status;

interface DraftAwareInterface
{
    public function isDraft(): bool;

    public function setDraft(bool $draft): static;
}
