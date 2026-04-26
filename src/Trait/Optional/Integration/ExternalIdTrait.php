<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Integration;

use Doctrine\ORM\Mapping as ORM;

trait ExternalIdTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $externalId = null;

    public function getExternalId(): ?string
    {
        return $this->externalId;
    }

    public function setExternalId(?string $externalId): static
    {
        $this->externalId = $externalId;

        return $this;
    }
}
