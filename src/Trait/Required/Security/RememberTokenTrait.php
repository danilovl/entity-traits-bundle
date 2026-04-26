<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Security;

use Doctrine\ORM\Mapping as ORM;

trait RememberTokenTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $rememberToken;

    public function getRememberToken(): string
    {
        return $this->rememberToken;
    }

    public function setRememberToken(string $rememberToken): static
    {
        $this->rememberToken = $rememberToken;

        return $this;
    }
}
