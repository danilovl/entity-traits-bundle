<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use Doctrine\ORM\Mapping as ORM;

trait ReorderLevelTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $reorderLevel = null;

    public function getReorderLevel(): ?int
    {
        return $this->reorderLevel;
    }

    public function setReorderLevel(?int $reorderLevel): static
    {
        $this->reorderLevel = $reorderLevel;

        return $this;
    }
}
