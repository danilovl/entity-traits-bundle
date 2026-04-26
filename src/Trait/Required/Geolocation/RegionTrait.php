<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Geolocation;

use Doctrine\ORM\Mapping as ORM;

trait RegionTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $region;

    public function getRegion(): string
    {
        return $this->region;
    }

    public function setRegion(string $region): static
    {
        $this->region = $region;

        return $this;
    }
}
