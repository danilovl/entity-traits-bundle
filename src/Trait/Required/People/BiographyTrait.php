<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\People;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait BiographyTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: false)]
    protected string $biography;

    public function getBiography(): string
    {
        return $this->biography;
    }

    public function setBiography(string $biography): static
    {
        $this->biography = $biography;

        return $this;
    }
}
