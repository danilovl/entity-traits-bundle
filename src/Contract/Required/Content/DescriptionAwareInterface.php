<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Content;

interface DescriptionAwareInterface
{
    public function getDescription(): string;

    public function setDescription(string $description): static;
}
