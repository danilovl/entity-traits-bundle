<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface HeadlineAwareInterface
{
    public function getHeadline(): string;

    public function setHeadline(string $headline): static;
}
