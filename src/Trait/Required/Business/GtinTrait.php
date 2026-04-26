<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait GtinTrait
{
    #[ORM\Column(length: 14, nullable: false)]
    protected string $gtin;

    public function getGtin(): string
    {
        return $this->gtin;
    }

    public function setGtin(string $gtin): static
    {
        $this->gtin = $gtin;

        return $this;
    }
}
