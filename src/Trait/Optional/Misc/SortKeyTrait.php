<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;

trait SortKeyTrait
{
    #[ORM\Column(length: 255, nullable: true, options: ['default' => ''])]
    protected ?string $sortKey = null;

    public function getSortKey(): ?string
    {
        return $this->sortKey;
    }

    public function setSortKey(?string $sortKey): static
    {
        $this->sortKey = $sortKey;

        return $this;
    }
}
