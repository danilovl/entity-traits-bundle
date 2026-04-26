<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Status;

use Doctrine\ORM\Mapping as ORM;

trait ReadTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $read = false;

    public function isRead(): bool
    {
        return $this->read;
    }

    public function setRead(bool $read): static
    {
        $this->read = $read;

        return $this;
    }

    public function toggleRead(): static
    {
        $this->read = !$this->read;

        return $this;
    }
}
