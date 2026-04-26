<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait SecondaryEmailTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $secondaryEmail;

    public function getSecondaryEmail(): string
    {
        return $this->secondaryEmail;
    }

    public function setSecondaryEmail(string $secondaryEmail): static
    {
        $this->secondaryEmail = $secondaryEmail;

        return $this;
    }
}
