<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait DislikesCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $dislikesCount = null;

    public function getDislikesCount(): ?int
    {
        return $this->dislikesCount;
    }

    public function setDislikesCount(?int $dislikesCount): static
    {
        $this->dislikesCount = $dislikesCount;

        return $this;
    }

    public function incrementDislikesCount(int $by = 1): static
    {
        $this->dislikesCount = ($this->dislikesCount ?? 0) + $by;

        return $this;
    }

    public function decrementDislikesCount(int $by = 1): static
    {
        $this->dislikesCount = ($this->dislikesCount ?? 0) - $by;

        return $this;
    }
}
