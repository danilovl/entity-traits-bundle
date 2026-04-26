<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface SecretAwareInterface
{
    public function getSecret(): ?string;

    public function setSecret(?string $secret): static;
}
