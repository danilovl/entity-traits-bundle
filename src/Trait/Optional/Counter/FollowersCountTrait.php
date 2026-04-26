<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait FollowersCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $followersCount = null;

    public function getFollowersCount(): ?int
    {
        return $this->followersCount;
    }

    public function setFollowersCount(?int $followersCount): static
    {
        $this->followersCount = $followersCount;

        return $this;
    }

    public function incrementFollowersCount(int $by = 1): static
    {
        $this->followersCount = ($this->followersCount ?? 0) + $by;

        return $this;
    }

    public function decrementFollowersCount(int $by = 1): static
    {
        $this->followersCount = ($this->followersCount ?? 0) - $by;

        return $this;
    }
}
