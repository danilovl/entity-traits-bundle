<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geographic;

use Doctrine\ORM\Mapping as ORM;

trait LocaleTrait
{
    #[ORM\Column(length: 5, nullable: true)]
    protected ?string $locale = null;

    public function getLocale(): ?string
    {
        return $this->locale;
    }

    public function setLocale(?string $locale): static
    {
        $this->locale = $locale;

        return $this;
    }
}
