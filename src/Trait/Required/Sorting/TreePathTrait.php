<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Sorting;

use Doctrine\ORM\Mapping as ORM;

trait TreePathTrait
{
    #[ORM\Column(length: 500, nullable: false)]
    protected string $path;

    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $depth = 0;

    public function getPath(): string
    {
        return $this->path;
    }

    public function setPath(string $path): static
    {
        $this->path = $path;

        return $this;
    }

    public function getDepth(): int
    {
        return $this->depth;
    }

    public function setDepth(int $depth): static
    {
        $this->depth = $depth;

        return $this;
    }
}
