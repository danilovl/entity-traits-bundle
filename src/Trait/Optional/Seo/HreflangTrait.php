<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait HreflangTrait
{
    /**
     * @var array<string, string>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $hreflang = null;

    /**
     * @return array<string, string>|null
     */
    public function getHreflang(): ?array
    {
        return $this->hreflang;
    }

    /**
     * @param array<string, string>|null $hreflang
     */
    public function setHreflang(?array $hreflang): static
    {
        $this->hreflang = $hreflang;

        return $this;
    }

    public function setHreflangLocale(string $locale, string $url): static
    {
        $this->hreflang ??= [];
        $this->hreflang[$locale] = $url;

        return $this;
    }

    public function removeHreflangLocale(string $locale): static
    {
        unset($this->hreflang[$locale]);

        return $this;
    }
}
