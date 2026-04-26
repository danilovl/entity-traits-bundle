<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait DownloadsCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $downloadsCount = 0;

    public function getDownloadsCount(): int
    {
        return $this->downloadsCount;
    }

    public function setDownloadsCount(int $downloadsCount): static
    {
        $this->downloadsCount = $downloadsCount;

        return $this;
    }

    public function incrementDownloadsCount(int $by = 1): static
    {
        $this->downloadsCount += $by;

        return $this;
    }

    public function decrementDownloadsCount(int $by = 1): static
    {
        $this->downloadsCount -= $by;

        return $this;
    }
}
