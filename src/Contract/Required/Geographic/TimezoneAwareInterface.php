<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geographic;

interface TimezoneAwareInterface
{
    public function getTimezone(): string;

    public function setTimezone(string $timezone): static;
}
