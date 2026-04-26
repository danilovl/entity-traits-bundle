<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface DurationAwareInterface
{
    public function getDuration(): ?int;

    public function setDuration(?int $duration): static;
}
