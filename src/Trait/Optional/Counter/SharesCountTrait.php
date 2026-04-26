<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait SharesCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $sharesCount = null;

    public function getSharesCount(): ?int
    {
        return $this->sharesCount;
    }

    public function setSharesCount(?int $sharesCount): static
    {
        $this->sharesCount = $sharesCount;

        return $this;
    }

    public function incrementSharesCount(int $by = 1): static
    {
        $this->sharesCount = ($this->sharesCount ?? 0) + $by;

        return $this;
    }

    public function decrementSharesCount(int $by = 1): static
    {
        $this->sharesCount = ($this->sharesCount ?? 0) - $by;

        return $this;
    }
}
