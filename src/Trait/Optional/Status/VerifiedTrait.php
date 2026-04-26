<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Status;

use Doctrine\ORM\Mapping as ORM;

trait VerifiedTrait
{
    #[ORM\Column(nullable: true, options: ['default' => false])]
    protected ?bool $verified = null;

    public function isVerified(): ?bool
    {
        return $this->verified;
    }

    public function setVerified(?bool $verified): static
    {
        $this->verified = $verified;

        return $this;
    }

    public function toggleVerified(): static
    {
        $this->verified = !($this->verified ?? false);

        return $this;
    }
}
