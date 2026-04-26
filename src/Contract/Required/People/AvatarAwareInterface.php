<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface AvatarAwareInterface
{
    public function getAvatar(): string;

    public function setAvatar(string $avatar): static;
}
