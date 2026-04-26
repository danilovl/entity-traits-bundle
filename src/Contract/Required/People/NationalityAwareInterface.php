<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface NationalityAwareInterface
{
    public function getNationality(): string;

    public function setNationality(string $nationality): static;
}
