<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Security;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ApiKeyTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $apiKey;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $apiKeyExpiresAt;

    public function getApiKey(): string
    {
        return $this->apiKey;
    }

    public function setApiKey(string $apiKey): static
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    public function getApiKeyExpiresAt(): DateTimeImmutable
    {
        return $this->apiKeyExpiresAt;
    }

    public function setApiKeyExpiresAt(DateTimeImmutable $apiKeyExpiresAt): static
    {
        $this->apiKeyExpiresAt = $apiKeyExpiresAt;

        return $this;
    }
}
