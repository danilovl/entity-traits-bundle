<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface ExtrasAwareInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function getExtras(): ?array;

    /**
     * @param array<string, mixed>|null $extras
     */
    public function setExtras(?array $extras): static;

    public function getExtra(string $key, mixed $default = null): mixed;

    public function setExtra(string $key, mixed $value): static;
}
