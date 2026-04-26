<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geographic;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait LocationTrait
{
    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $latitude = null;

    #[ORM\Column(type: Types::FLOAT, nullable: true)]
    protected ?float $longitude = null;

    public function getLatitude(): ?float
    {
        return $this->latitude;
    }

    public function setLatitude(?float $latitude): static
    {
        $this->latitude = $latitude;

        return $this;
    }

    public function getLongitude(): ?float
    {
        return $this->longitude;
    }

    public function setLongitude(?float $longitude): static
    {
        $this->longitude = $longitude;

        return $this;
    }

    public function hasLocation(): bool
    {
        return $this->latitude !== null && $this->longitude !== null;
    }
}
