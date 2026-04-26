<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Sorting;

interface PriorityAwareInterface
{
    public function getPriority(): ?int;

    public function setPriority(?int $priority): static;
}
