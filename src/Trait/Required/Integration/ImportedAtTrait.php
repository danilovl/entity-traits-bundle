<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Integration;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ImportedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $importedAt;

    public function getImportedAt(): DateTimeImmutable
    {
        return $this->importedAt;
    }

    public function setImportedAt(DateTimeImmutable $importedAt): static
    {
        $this->importedAt = $importedAt;

        return $this;
    }
}
