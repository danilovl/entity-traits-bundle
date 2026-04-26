<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Counter;

interface DislikesCountAwareInterface
{
    public function getDislikesCount(): int;

    public function setDislikesCount(int $dislikesCount): static;

    public function incrementDislikesCount(int $by = 1): static;

    public function decrementDislikesCount(int $by = 1): static;
}
