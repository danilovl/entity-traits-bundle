<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\People;

use Doctrine\ORM\Mapping as ORM;

trait LastNameTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $lastName;

    public function getLastName(): string
    {
        return $this->lastName;
    }

    public function setLastName(string $lastName): static
    {
        $this->lastName = $lastName;

        return $this;
    }
}
