<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\People;

use Doctrine\ORM\Mapping as ORM;

trait PronounsTrait
{
    #[ORM\Column(length: 50, nullable: false)]
    protected string $pronouns;

    public function getPronouns(): string
    {
        return $this->pronouns;
    }

    public function setPronouns(string $pronouns): static
    {
        $this->pronouns = $pronouns;

        return $this;
    }
}
