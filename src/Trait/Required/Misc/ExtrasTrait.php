<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Misc;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ExtrasTrait
{
    /**
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON, nullable: false)]
    protected array $extras = [];

    /**
     * @return array<string, mixed>
     */
    public function getExtras(): array
    {
        return $this->extras;
    }

    /**
     * @param array<string, mixed> $extras
     */
    public function setExtras(array $extras): static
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
        $this->extras[$key] = $value;

        return $this;
    }
}
