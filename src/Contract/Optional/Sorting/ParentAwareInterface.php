<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Sorting;

use Doctrine\Common\Collections\Collection;

interface ParentAwareInterface
{
    public function getParent(): ?self;

    public function setParent(?self $parent): static;

    /**
     * @return Collection<int, static>
     */
    public function getChildren(): Collection;

    public function isRoot(): bool;

    public function hasChildren(): bool;
}
