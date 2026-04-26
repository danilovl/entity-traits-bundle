<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface SettingsAwareInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function getSettings(): ?array;

    /**
     * @param array<string, mixed>|null $settings
     */
    public function setSettings(?array $settings): static;

    public function getSetting(string $key, mixed $default = null): mixed;

    public function setSetting(string $key, mixed $value): static;
}
