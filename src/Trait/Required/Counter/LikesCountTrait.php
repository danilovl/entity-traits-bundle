<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait LikesCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $likesCount = 0;

    public function getLikesCount(): int
    {
        return $this->likesCount;
    }

    public function setLikesCount(int $likesCount): static
    {
        $this->likesCount = $likesCount;

        return $this;
    }

    public function incrementLikesCount(int $by = 1): static
    {
        $this->likesCount += $by;

        return $this;
    }

    public function decrementLikesCount(int $by = 1): static
    {
        $this->likesCount -= $by;

        return $this;
    }
}
