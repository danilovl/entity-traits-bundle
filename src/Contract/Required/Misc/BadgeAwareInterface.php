<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface BadgeAwareInterface
{
    public function getBadge(): string;

    public function setBadge(string $badge): static;
}
