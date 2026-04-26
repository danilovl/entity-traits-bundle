<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Doctrine\ORM\Mapping as ORM;

trait UsernameTrait
{
    #[ORM\Column(length: 100, nullable: true)]
    protected ?string $username = null;

    public function getUsername(): ?string
    {
        return $this->username;
    }

    public function setUsername(?string $username): static
    {
        $this->username = $username;

        return $this;
    }
}
