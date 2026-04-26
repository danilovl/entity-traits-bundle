<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait BarcodeTrait
{
    #[ORM\Column(length: 32, nullable: true)]
    protected ?string $barcode = null;

    public function getBarcode(): ?string
    {
        return $this->barcode;
    }

    public function setBarcode(?string $barcode): static
    {
        $this->barcode = $barcode;

        return $this;
    }
}
