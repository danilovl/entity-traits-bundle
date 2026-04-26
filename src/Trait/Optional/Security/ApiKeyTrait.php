<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Security;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ApiKeyTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $apiKey = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $apiKeyExpiresAt = null;

    public function getApiKey(): ?string
    {
        return $this->apiKey;
    }

    public function setApiKey(?string $apiKey): static
    {
        $this->apiKey = $apiKey;

        return $this;
    }

    public function getApiKeyExpiresAt(): ?DateTimeImmutable
    {
        return $this->apiKeyExpiresAt;
    }

    public function setApiKeyExpiresAt(?DateTimeImmutable $apiKeyExpiresAt): static
    {
        $this->apiKeyExpiresAt = $apiKeyExpiresAt;

        return $this;
    }
}
