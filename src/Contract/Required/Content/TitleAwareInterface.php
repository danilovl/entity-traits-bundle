<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Content;

interface TitleAwareInterface
{
    public function getTitle(): string;

    public function setTitle(string $title): static;
}
