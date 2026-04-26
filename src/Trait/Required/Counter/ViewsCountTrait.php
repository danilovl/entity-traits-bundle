<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait ViewsCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $viewsCount = 0;

    public function getViewsCount(): int
    {
        return $this->viewsCount;
    }

    public function setViewsCount(int $viewsCount): static
    {
        $this->viewsCount = $viewsCount;

        return $this;
    }

    public function incrementViewsCount(int $by = 1): static
    {
        $this->viewsCount += $by;

        return $this;
    }

    public function decrementViewsCount(int $by = 1): static
    {
        $this->viewsCount -= $by;

        return $this;
    }
}
