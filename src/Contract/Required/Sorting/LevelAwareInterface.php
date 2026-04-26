<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Sorting;

interface LevelAwareInterface
{
    public function getLevel(): int;

    public function setLevel(int $level): static;
}
