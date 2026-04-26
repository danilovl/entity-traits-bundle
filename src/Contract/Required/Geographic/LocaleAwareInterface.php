<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Geographic;

interface LocaleAwareInterface
{
    public function getLocale(): string;

    public function setLocale(string $locale): static;
}
