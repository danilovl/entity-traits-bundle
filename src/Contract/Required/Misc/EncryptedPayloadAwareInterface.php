<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface EncryptedPayloadAwareInterface
{
    public function getEncryptedPayload(): string;

    public function setEncryptedPayload(string $encryptedPayload): static;
}
