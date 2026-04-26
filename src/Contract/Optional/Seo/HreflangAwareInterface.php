<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface HreflangAwareInterface
{
    /**
     * @return array<string, string>|null
     */
    public function getHreflang(): ?array;

    /**
     * @param array<string, string>|null $hreflang
     */
    public function setHreflang(?array $hreflang): static;

    public function setHreflangLocale(string $locale, string $url): static;

    public function removeHreflangLocale(string $locale): static;
}
