<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait MinimumQuantityTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $minimumQuantity = 0;

    public function getMinimumQuantity(): int
    {
        return $this->minimumQuantity;
    }

    public function setMinimumQuantity(int $minimumQuantity): static
    {
        $this->minimumQuantity = $minimumQuantity;

        return $this;
    }
}
