<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait MobilePhoneTrait
{
    #[ORM\Column(length: 30, nullable: false)]
    protected string $mobilePhone;

    public function getMobilePhone(): string
    {
        return $this->mobilePhone;
    }

    public function setMobilePhone(string $mobilePhone): static
    {
        $this->mobilePhone = $mobilePhone;

        return $this;
    }
}
