<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface NameAwareInterface
{
    public function getName(): ?string;

    public function setName(?string $name): static;
}
