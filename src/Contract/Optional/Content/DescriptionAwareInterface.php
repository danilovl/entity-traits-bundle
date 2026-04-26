<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface DescriptionAwareInterface
{
    public function getDescription(): ?string;

    public function setDescription(?string $description): static;
}
