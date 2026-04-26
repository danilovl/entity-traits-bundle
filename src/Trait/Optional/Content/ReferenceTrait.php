<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Content;

use Doctrine\ORM\Mapping as ORM;

trait ReferenceTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $reference = null;

    public function getReference(): ?string
    {
        return $this->reference;
    }

    public function setReference(?string $reference): static
    {
        $this->reference = $reference;

        return $this;
    }
}
