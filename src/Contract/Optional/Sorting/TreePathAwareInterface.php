<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Sorting;

interface TreePathAwareInterface
{
    public function getPath(): ?string;

    public function setPath(?string $path): static;

    public function getDepth(): ?int;

    public function setDepth(?int $depth): static;
}
