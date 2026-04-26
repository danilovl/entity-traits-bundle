<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface SubscribersCountAwareInterface
{
    public function getSubscribersCount(): ?int;

    public function setSubscribersCount(?int $subscribersCount): static;

    public function incrementSubscribersCount(int $by = 1): static;

    public function decrementSubscribersCount(int $by = 1): static;
}
