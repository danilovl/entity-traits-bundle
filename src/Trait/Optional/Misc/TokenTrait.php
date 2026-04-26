<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;

trait TokenTrait
{
    #[ORM\Column(length: 100, unique: true, nullable: true)]
    protected ?string $token = null;

    public function getToken(): ?string
    {
        return $this->token;
    }

    public function setToken(?string $token): static
    {
        $this->token = $token;

        return $this;
    }
}
