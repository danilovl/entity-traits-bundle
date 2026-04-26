<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Integration;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait SyncedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $syncedAt;

    public function getSyncedAt(): DateTimeImmutable
    {
        return $this->syncedAt;
    }

    public function setSyncedAt(DateTimeImmutable $syncedAt): static
    {
        $this->syncedAt = $syncedAt;

        return $this;
    }
}
