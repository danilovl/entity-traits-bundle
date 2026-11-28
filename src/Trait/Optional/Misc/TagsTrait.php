<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait TagsTrait
{
    /**
     * @var array<int, string>
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $tags = null;

    /**
     * @return array<int, string>
     */
    public function getTags(): ?array
    {
        return $this->tags;
    }

    /**
     * @param array<int, string> $tags
     */
    public function setTags(?array $tags): static
    {
        if ($tags !== null) {
            $uniqueTags = array_unique($tags);
            $tags = array_values($uniqueTags);
        }

        $this->tags = $tags;

        return $this;
    }

    public function addTag(string $tag): static
    {
        $this->tags ??= [];

        if (!in_array($tag, $this->tags, true)) {
            $this->tags[] = $tag;
        }

        return $this;
    }

    public function removeTag(string $tag): static
    {
        $filtered = array_filter(
            $this->tags ?? [],
            static fn (string $existing): bool => $existing !== $tag,
        );
        $this->tags = array_values($filtered);

        return $this;
    }

    public function hasTag(string $tag): bool
    {
        return in_array($tag, $this->tags ?? [], true);
    }
}
