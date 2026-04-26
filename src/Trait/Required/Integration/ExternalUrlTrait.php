<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Integration;

use Doctrine\ORM\Mapping as ORM;

trait ExternalUrlTrait
{
    #[ORM\Column(length: 2_048, nullable: false)]
    protected string $externalUrl;

    public function getExternalUrl(): string
    {
        return $this->externalUrl;
    }

    public function setExternalUrl(string $externalUrl): static
    {
        $this->externalUrl = $externalUrl;

        return $this;
    }
}
