<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait LockedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $lockedAt;

    public function getLockedAt(): DateTimeImmutable
    {
        return $this->lockedAt;
    }

    public function setLockedAt(DateTimeImmutable $lockedAt): static
    {
        $this->lockedAt = $lockedAt;

        return $this;
    }

    public function isLocked(): bool
    {
        return $this->lockedAt !== null;
    }

    public function lock(): static
    {
        $this->lockedAt = new DateTimeImmutable;

        return $this;
    }

    public function unlock(): static
    {
        $this->lockedAt = null;

        return $this;
    }
}
