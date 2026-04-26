<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Doctrine\ORM\Mapping as ORM;

trait DisplayNameTrait
{
    #[ORM\Column(length: 150, nullable: true)]
    protected ?string $displayName = null;

    public function getDisplayName(): ?string
    {
        return $this->displayName;
    }

    public function setDisplayName(?string $displayName): static
    {
        $this->displayName = $displayName;

        return $this;
    }
}
