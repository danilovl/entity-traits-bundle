<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait ClicksCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $clicksCount = null;

    public function getClicksCount(): ?int
    {
        return $this->clicksCount;
    }

    public function setClicksCount(?int $clicksCount): static
    {
        $this->clicksCount = $clicksCount;

        return $this;
    }

    public function incrementClicksCount(int $by = 1): static
    {
        $this->clicksCount = ($this->clicksCount ?? 0) + $by;

        return $this;
    }

    public function decrementClicksCount(int $by = 1): static
    {
        $this->clicksCount = ($this->clicksCount ?? 0) - $by;

        return $this;
    }
}
