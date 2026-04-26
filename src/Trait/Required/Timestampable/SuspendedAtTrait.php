<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait SuspendedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $suspendedAt;

    public function getSuspendedAt(): DateTimeImmutable
    {
        return $this->suspendedAt;
    }

    public function setSuspendedAt(DateTimeImmutable $suspendedAt): static
    {
        $this->suspendedAt = $suspendedAt;

        return $this;
    }
}
