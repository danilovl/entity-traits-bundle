<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Integration;

use Doctrine\ORM\Mapping as ORM;

trait ExternalSourceTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $externalSource;

    public function getExternalSource(): string
    {
        return $this->externalSource;
    }

    public function setExternalSource(string $externalSource): static
    {
        $this->externalSource = $externalSource;

        return $this;
    }
}
