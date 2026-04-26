<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ArchivedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $archivedAt;

    public function getArchivedAt(): DateTimeImmutable
    {
        return $this->archivedAt;
    }

    public function setArchivedAt(DateTimeImmutable $archivedAt): static
    {
        $this->archivedAt = $archivedAt;

        return $this;
    }

    public function isArchived(): bool
    {
        return $this->archivedAt !== null;
    }

    public function archive(): static
    {
        $this->archivedAt = new DateTimeImmutable;

        return $this;
    }

    public function unarchive(): static
    {
        $this->archivedAt = null;

        return $this;
    }
}
