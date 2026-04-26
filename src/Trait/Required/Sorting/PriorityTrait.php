<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Sorting;

use Doctrine\ORM\Mapping as ORM;

trait PriorityTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $priority = 0;

    public function getPriority(): int
    {
        return $this->priority;
    }

    public function setPriority(int $priority): static
    {
        $this->priority = $priority;

        return $this;
    }
}
