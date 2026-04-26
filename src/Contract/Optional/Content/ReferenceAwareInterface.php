<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface ReferenceAwareInterface
{
    public function getReference(): ?string;

    public function setReference(?string $reference): static;
}
