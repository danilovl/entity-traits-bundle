<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface FingerprintAwareInterface
{
    public function getFingerprint(): string;

    public function setFingerprint(string $fingerprint): static;
}
