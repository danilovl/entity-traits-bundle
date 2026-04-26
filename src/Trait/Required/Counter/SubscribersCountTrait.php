<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait SubscribersCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $subscribersCount = 0;

    public function getSubscribersCount(): int
    {
        return $this->subscribersCount;
    }

    public function setSubscribersCount(int $subscribersCount): static
    {
        $this->subscribersCount = $subscribersCount;

        return $this;
    }

    public function incrementSubscribersCount(int $by = 1): static
    {
        $this->subscribersCount += $by;

        return $this;
    }

    public function decrementSubscribersCount(int $by = 1): static
    {
        $this->subscribersCount -= $by;

        return $this;
    }
}
