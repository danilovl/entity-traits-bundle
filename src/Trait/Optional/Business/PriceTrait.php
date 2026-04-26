<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait PriceTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $price = null;

    public function getPrice(): ?int
    {
        return $this->price;
    }

    public function setPrice(?int $price): static
    {
        $this->price = $price;

        return $this;
    }
}
