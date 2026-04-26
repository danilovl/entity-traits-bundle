<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Sorting;

use Doctrine\ORM\Mapping as ORM;

trait PriorityTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $priority = null;

    public function getPriority(): ?int
    {
        return $this->priority;
    }

    public function setPriority(?int $priority): static
    {
        $this->priority = $priority;

        return $this;
    }
}
