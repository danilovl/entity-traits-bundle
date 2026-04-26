<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Business;

interface IsbnAwareInterface
{
    public function getIsbn(): string;

    public function setIsbn(string $isbn): static;
}
