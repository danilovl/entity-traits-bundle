<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Content;

interface CodeAwareInterface
{
    public function getCode(): ?string;

    public function setCode(?string $code): static;
}
