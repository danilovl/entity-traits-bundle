<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface HeadlineAwareInterface
{
    public function getHeadline(): ?string;

    public function setHeadline(?string $headline): static;
}
