<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait EmailTrait
{
    #[ORM\Column(length: 180, nullable: false)]
    protected string $email;

    public function getEmail(): string
    {
        return $this->email;
    }

    public function setEmail(string $email): static
    {
        $this->email = $email;

        return $this;
    }
}
