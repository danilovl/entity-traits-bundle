<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait RegionTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $region = null;

    public function getRegion(): ?string
    {
        return $this->region;
    }

    public function setRegion(?string $region): static
    {
        $this->region = $region;

        return $this;
    }
}
