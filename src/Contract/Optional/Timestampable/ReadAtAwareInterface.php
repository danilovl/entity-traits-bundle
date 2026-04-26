<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface ReadAtAwareInterface
{
    public function getReadAt(): ?DateTimeImmutable;

    public function setReadAt(?DateTimeImmutable $readAt): static;
}
