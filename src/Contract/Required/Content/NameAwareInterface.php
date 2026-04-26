<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Content;

interface NameAwareInterface
{
    public function getName(): string;

    public function setName(string $name): static;
}
