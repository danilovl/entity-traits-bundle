<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface SharesCountAwareInterface
{
    public function getSharesCount(): ?int;

    public function setSharesCount(?int $sharesCount): static;

    public function incrementSharesCount(int $by = 1): static;

    public function decrementSharesCount(int $by = 1): static;
}
