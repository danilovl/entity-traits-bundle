<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface TwitterCardAwareInterface
{
    public function getTwitterCard(): ?string;

    public function setTwitterCard(?string $twitterCard): static;

    public function getTwitterTitle(): ?string;

    public function setTwitterTitle(?string $twitterTitle): static;

    public function getTwitterDescription(): ?string;

    public function setTwitterDescription(?string $twitterDescription): static;

    public function getTwitterImage(): ?string;

    public function setTwitterImage(?string $twitterImage): static;
}
