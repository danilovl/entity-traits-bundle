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
        $this->tags = $tags !== null ? array_values(array_unique($tags)) : null;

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
        $this->tags = array_values(array_filter(
            $this->tags ?? [],
            static fn (string $existing): bool => $existing !== $tag,
        ));

        return $this;
    }

    public function hasTag(string $tag): bool
    {
        return in_array($tag, $this->tags ?? [], true);
    }
}
