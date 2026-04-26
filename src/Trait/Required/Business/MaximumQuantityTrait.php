<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Business;

use Doctrine\ORM\Mapping as ORM;

trait MaximumQuantityTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $maximumQuantity = 0;

    public function getMaximumQuantity(): int
    {
        return $this->maximumQuantity;
    }

    public function setMaximumQuantity(int $maximumQuantity): static
    {
        $this->maximumQuantity = $maximumQuantity;

        return $this;
    }
}
