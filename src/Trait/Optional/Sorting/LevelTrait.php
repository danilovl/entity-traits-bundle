<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Sorting;

use Doctrine\ORM\Mapping as ORM;

trait LevelTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $level = null;

    public function getLevel(): ?int
    {
        return $this->level;
    }

    public function setLevel(?int $level): static
    {
        $this->level = $level;

        return $this;
    }
}
