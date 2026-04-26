<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Integration;

use Doctrine\ORM\Mapping as ORM;

trait ExternalSourceTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $externalSource = null;

    public function getExternalSource(): ?string
    {
        return $this->externalSource;
    }

    public function setExternalSource(?string $externalSource): static
    {
        $this->externalSource = $externalSource;

        return $this;
    }
}
