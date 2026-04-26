<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Security;

interface TwoFactorEnabledAwareInterface
{
    public function isTwoFactorEnabled(): bool;

    public function setTwoFactorEnabled(bool $twoFactorEnabled): static;

    public function getTwoFactorSecret(): string;

    public function setTwoFactorSecret(string $twoFactorSecret): static;
}
