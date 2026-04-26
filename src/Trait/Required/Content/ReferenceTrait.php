<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Content;

use Doctrine\ORM\Mapping as ORM;

trait ReferenceTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $reference;

    public function getReference(): string
    {
        return $this->reference;
    }

    public function setReference(string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }
}
