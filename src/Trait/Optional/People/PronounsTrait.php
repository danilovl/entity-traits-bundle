<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Doctrine\ORM\Mapping as ORM;

trait PronounsTrait
{
    #[ORM\Column(length: 50, nullable: true)]
    protected ?string $pronouns = null;

    public function getPronouns(): ?string
    {
        return $this->pronouns;
    }

    public function setPronouns(?string $pronouns): static
    {
        $this->pronouns = $pronouns;

        return $this;
    }
}
