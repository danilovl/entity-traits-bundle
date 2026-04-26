<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface ViewsCountAwareInterface
{
    public function getViewsCount(): ?int;

    public function setViewsCount(?int $viewsCount): static;

    public function incrementViewsCount(int $by = 1): static;

    public function decrementViewsCount(int $by = 1): static;
}
