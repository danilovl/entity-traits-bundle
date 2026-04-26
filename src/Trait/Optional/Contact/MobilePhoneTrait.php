<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Contact;

use Doctrine\ORM\Mapping as ORM;

trait MobilePhoneTrait
{
    #[ORM\Column(length: 30, nullable: true)]
    protected ?string $mobilePhone = null;

    public function getMobilePhone(): ?string
    {
        return $this->mobilePhone;
    }

    public function setMobilePhone(?string $mobilePhone): static
    {
        $this->mobilePhone = $mobilePhone;

        return $this;
    }
}
