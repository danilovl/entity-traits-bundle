<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait BannedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $banned = null;

    public function isBanned(): ?bool
    {
        return $this->banned;
    }

    public function setBanned(?bool $banned): static
    {
        $this->banned = $banned;

        return $this;
    }

    public function toggleBanned(): static
    {
        $this->banned = !($this->banned ?? false);

        return $this;
    }
}
