<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Security;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait LockedUntilTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $lockedUntil;

    public function getLockedUntil(): DateTimeImmutable
    {
        return $this->lockedUntil;
    }

    public function setLockedUntil(DateTimeImmutable $lockedUntil): static
    {
        $this->lockedUntil = $lockedUntil;

        return $this;
    }

    public function isCurrentlyLocked(): bool
    {
        return $this->lockedUntil > new DateTimeImmutable;
    }
}
