<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait SpamTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $spam = null;

    public function isSpam(): ?bool
    {
        return $this->spam;
    }

    public function setSpam(?bool $spam): static
    {
        $this->spam = $spam;

        return $this;
    }

    public function toggleSpam(): static
    {
        $this->spam = !($this->spam ?? false);

        return $this;
    }
}
