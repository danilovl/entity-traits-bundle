<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait SharesCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $sharesCount = 0;

    public function getSharesCount(): int
    {
        return $this->sharesCount;
    }

    public function setSharesCount(int $sharesCount): static
    {
        $this->sharesCount = $sharesCount;

        return $this;
    }

    public function incrementSharesCount(int $by = 1): static
    {
        $this->sharesCount += $by;

        return $this;
    }

    public function decrementSharesCount(int $by = 1): static
    {
        $this->sharesCount -= $by;

        return $this;
    }
}
