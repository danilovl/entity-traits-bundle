<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface MetadataAwareInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function getMetadata(): ?array;

    /**
     * @param array<string, mixed>|null $metadata
     */
    public function setMetadata(?array $metadata): static;

    public function getMetadataValue(string $key, mixed $default = null): mixed;

    public function setMetadataValue(?string $key, mixed $value): static;
}
