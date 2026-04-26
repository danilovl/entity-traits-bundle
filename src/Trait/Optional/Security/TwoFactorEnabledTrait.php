<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Security;

use Doctrine\ORM\Mapping as ORM;

trait TwoFactorEnabledTrait
{
    #[ORM\Column(nullable: false, options: ['default' => false])]
    protected bool $twoFactorEnabled = false;

    #[ORM\Column(length: 64, nullable: true)]
    protected ?string $twoFactorSecret = null;

    public function isTwoFactorEnabled(): bool
    {
        return $this->twoFactorEnabled;
    }

    public function setTwoFactorEnabled(bool $twoFactorEnabled): static
    {
        $this->twoFactorEnabled = $twoFactorEnabled;

        return $this;
    }

    public function getTwoFactorSecret(): ?string
    {
        return $this->twoFactorSecret;
    }

    public function setTwoFactorSecret(?string $twoFactorSecret): static
    {
        $this->twoFactorSecret = $twoFactorSecret;

        return $this;
    }
}
