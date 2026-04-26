<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Contact;

use Doctrine\ORM\Mapping as ORM;

trait EmergencyContactTrait
{
    #[ORM\Column(length: 150, nullable: false)]
    protected string $emergencyContactName;

    #[ORM\Column(length: 30, nullable: false)]
    protected string $emergencyContactPhone;

    public function getEmergencyContactName(): string
    {
        return $this->emergencyContactName;
    }

    public function setEmergencyContactName(string $emergencyContactName): static
    {
        $this->emergencyContactName = $emergencyContactName;

        return $this;
    }

    public function getEmergencyContactPhone(): string
    {
        return $this->emergencyContactPhone;
    }

    public function setEmergencyContactPhone(string $emergencyContactPhone): static
    {
        $this->emergencyContactPhone = $emergencyContactPhone;

        return $this;
    }
}
