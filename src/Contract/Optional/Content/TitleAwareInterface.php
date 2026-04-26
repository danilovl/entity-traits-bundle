<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface TitleAwareInterface
{
    public function getTitle(): ?string;

    public function setTitle(?string $title): static;
}
