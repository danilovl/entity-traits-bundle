<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait DislikesCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $dislikesCount = 0;

    public function getDislikesCount(): int
    {
        return $this->dislikesCount;
    }

    public function setDislikesCount(int $dislikesCount): static
    {
        $this->dislikesCount = $dislikesCount;

        return $this;
    }

    public function incrementDislikesCount(int $by = 1): static
    {
        $this->dislikesCount += $by;

        return $this;
    }

    public function decrementDislikesCount(int $by = 1): static
    {
        $this->dislikesCount -= $by;

        return $this;
    }
}
