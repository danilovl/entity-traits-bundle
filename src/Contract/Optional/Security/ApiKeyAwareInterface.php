<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Security;

use DateTimeImmutable;

interface ApiKeyAwareInterface
{
    public function getApiKey(): ?string;

    public function setApiKey(?string $apiKey): static;

    public function getApiKeyExpiresAt(): ?DateTimeImmutable;

    public function setApiKeyExpiresAt(?DateTimeImmutable $apiKeyExpiresAt): static;
}
