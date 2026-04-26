<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface BalanceAwareInterface
{
    public function getBalance(): ?int;

    public function setBalance(?int $balance): static;
}
