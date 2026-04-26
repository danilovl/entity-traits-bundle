<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait MinimumQuantityTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $minimumQuantity = null;

    public function getMinimumQuantity(): ?int
    {
        return $this->minimumQuantity;
    }

    public function setMinimumQuantity(?int $minimumQuantity): static
    {
        $this->minimumQuantity = $minimumQuantity;

        return $this;
    }
}
