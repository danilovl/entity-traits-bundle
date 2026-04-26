<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface UpdatedAtAwareInterface
{
    public function getUpdatedAt(): DateTimeImmutable;

    public function setUpdatedAt(DateTimeImmutable $updatedAt): static;
}
