<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface UserAgentAwareInterface
{
    public function getUserAgent(): ?string;

    public function setUserAgent(?string $userAgent): static;
}
