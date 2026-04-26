<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Security;

use Doctrine\ORM\Mapping as ORM;

trait RememberTokenTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $rememberToken = null;

    public function getRememberToken(): ?string
    {
        return $this->rememberToken;
    }

    public function setRememberToken(?string $rememberToken): static
    {
        $this->rememberToken = $rememberToken;

        return $this;
    }
}
