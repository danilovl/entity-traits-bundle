<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Seo;

interface HreflangAwareInterface
{
    /**
     * @return array<string, string>
     */
    public function getHreflang(): array;

    /**
     * @param array<string, string> $hreflang
     */
    public function setHreflang(array $hreflang): static;

    public function setHreflangLocale(string $locale, string $url): static;

    public function removeHreflangLocale(string $locale): static;
}
