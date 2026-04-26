<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface UserAgentAwareInterface
{
    public function getUserAgent(): string;

    public function setUserAgent(string $userAgent): static;
}
