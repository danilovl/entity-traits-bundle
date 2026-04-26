<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface NicknameAwareInterface
{
    public function getNickname(): string;

    public function setNickname(string $nickname): static;
}
