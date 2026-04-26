<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Counter;

interface BalanceAwareInterface
{
    public function getBalance(): int;

    public function setBalance(int $balance): static;
}
