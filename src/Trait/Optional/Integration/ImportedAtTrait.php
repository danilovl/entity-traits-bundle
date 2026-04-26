<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Integration;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ImportedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $importedAt = null;

    public function getImportedAt(): ?DateTimeImmutable
    {
        return $this->importedAt;
    }

    public function setImportedAt(?DateTimeImmutable $importedAt): static
    {
        $this->importedAt = $importedAt;

        return $this;
    }
}
