<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface EmergencyContactAwareInterface
{
    public function getEmergencyContactName(): ?string;

    public function setEmergencyContactName(?string $emergencyContactName): static;

    public function getEmergencyContactPhone(): ?string;

    public function setEmergencyContactPhone(?string $emergencyContactPhone): static;
}
