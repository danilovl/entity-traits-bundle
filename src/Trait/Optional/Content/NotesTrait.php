<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Content;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait NotesTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $notes = null;

    public function getNotes(): ?string
    {
        return $this->notes;
    }

    public function setNotes(?string $notes): static
    {
        $this->notes = $notes;

        return $this;
    }
}
