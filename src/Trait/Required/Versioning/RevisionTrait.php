<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Versioning;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait RevisionTrait
{
    #[ORM\Column(type: Types::INTEGER, nullable: false, options: ['default' => 0])]
    protected int $revision = 0;

    public function getRevision(): int
    {
        return $this->revision;
    }

    public function setRevision(int $revision): static
    {
        $this->revision = $revision;

        return $this;
    }

    public function incrementRevision(): static
    {
        $this->revision++;

        return $this;
    }
}
