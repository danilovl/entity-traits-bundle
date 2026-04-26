<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Misc;

interface TagsAwareInterface
{
    /**
     * @return array<int, string>
     */
    public function getTags(): array;

    /**
     * @param array<int, string> $tags
     */
    public function setTags(array $tags): static;

    public function addTag(string $tag): static;

    public function removeTag(string $tag): static;

    public function hasTag(string $tag): bool;
}
