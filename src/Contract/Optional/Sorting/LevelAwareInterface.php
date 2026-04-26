<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Sorting;

interface LevelAwareInterface
{
    public function getLevel(): ?int;

    public function setLevel(?int $level): static;
}
