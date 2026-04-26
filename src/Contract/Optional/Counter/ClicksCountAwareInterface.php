<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface ClicksCountAwareInterface
{
    public function getClicksCount(): ?int;

    public function setClicksCount(?int $clicksCount): static;

    public function incrementClicksCount(int $by = 1): static;

    public function decrementClicksCount(int $by = 1): static;
}
