<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait ClicksCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $clicksCount = 0;

    public function getClicksCount(): int
    {
        return $this->clicksCount;
    }

    public function setClicksCount(int $clicksCount): static
    {
        $this->clicksCount = $clicksCount;

        return $this;
    }

    public function incrementClicksCount(int $by = 1): static
    {
        $this->clicksCount += $by;

        return $this;
    }

    public function decrementClicksCount(int $by = 1): static
    {
        $this->clicksCount -= $by;

        return $this;
    }
}
