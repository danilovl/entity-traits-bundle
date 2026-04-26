<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface OgMetaAwareInterface
{
    public function getOgTitle(): ?string;

    public function setOgTitle(?string $ogTitle): static;

    public function getOgDescription(): ?string;

    public function setOgDescription(?string $ogDescription): static;

    public function getOgImage(): ?string;

    public function setOgImage(?string $ogImage): static;
}
