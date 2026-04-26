<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait PublicTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $public = false;

    public function isPublic(): bool
    {
        return $this->public;
    }

    public function setPublic(bool $public): static
    {
        $this->public = $public;

        return $this;
    }

    public function togglePublic(): static
    {
        $this->public = !$this->public;

        return $this;
    }
}
