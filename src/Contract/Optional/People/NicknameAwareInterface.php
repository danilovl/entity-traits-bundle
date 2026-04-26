<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface NicknameAwareInterface
{
    public function getNickname(): ?string;

    public function setNickname(?string $nickname): static;
}
