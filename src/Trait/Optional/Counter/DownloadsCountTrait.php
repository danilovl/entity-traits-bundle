<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait DownloadsCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $downloadsCount = null;

    public function getDownloadsCount(): ?int
    {
        return $this->downloadsCount;
    }

    public function setDownloadsCount(?int $downloadsCount): static
    {
        $this->downloadsCount = $downloadsCount;

        return $this;
    }

    public function incrementDownloadsCount(int $by = 1): static
    {
        $this->downloadsCount = ($this->downloadsCount ?? 0) + $by;

        return $this;
    }

    public function decrementDownloadsCount(int $by = 1): static
    {
        $this->downloadsCount = ($this->downloadsCount ?? 0) - $by;

        return $this;
    }
}
