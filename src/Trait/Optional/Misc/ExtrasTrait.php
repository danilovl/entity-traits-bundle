<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ExtrasTrait
{
    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $extras = null;

    /**
     * @return array<string, mixed>|null
     */
    public function getExtras(): ?array
    {
        return $this->extras;
    }

    /**
     * @param array<string, mixed>|null $extras
     */
    public function setExtras(?array $extras): static
    {
        $this->extras = $extras;

        return $this;
    }

    public function getExtra(string $key, mixed $default = null): mixed
    {
        return $this->extras[$key] ?? $default;
    }

    public function setExtra(string $key, mixed $value): static
    {
        $this->extras ??= [];
        $this->extras[$key] = $value;

        return $this;
    }
}
