<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait SubscribersCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $subscribersCount = null;

    public function getSubscribersCount(): ?int
    {
        return $this->subscribersCount;
    }

    public function setSubscribersCount(?int $subscribersCount): static
    {
        $this->subscribersCount = $subscribersCount;

        return $this;
    }

    public function incrementSubscribersCount(int $by = 1): static
    {
        $this->subscribersCount = ($this->subscribersCount ?? 0) + $by;

        return $this;
    }

    public function decrementSubscribersCount(int $by = 1): static
    {
        $this->subscribersCount = ($this->subscribersCount ?? 0) - $by;

        return $this;
    }
}
