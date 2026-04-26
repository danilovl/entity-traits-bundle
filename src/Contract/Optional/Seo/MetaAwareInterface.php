<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface MetaAwareInterface
{
    public function getMetaTitle(): ?string;

    public function setMetaTitle(?string $metaTitle): static;

    public function getMetaDescription(): ?string;

    public function setMetaDescription(?string $metaDescription): static;

    public function getMetaKeywords(): ?string;

    public function setMetaKeywords(?string $metaKeywords): static;
}
