<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Geographic;

interface LocaleAwareInterface
{
    public function getLocale(): ?string;

    public function setLocale(?string $locale): static;
}
