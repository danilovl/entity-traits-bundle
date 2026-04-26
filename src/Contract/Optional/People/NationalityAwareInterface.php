<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface NationalityAwareInterface
{
    public function getNationality(): ?string;

    public function setNationality(?string $nationality): static;
}
