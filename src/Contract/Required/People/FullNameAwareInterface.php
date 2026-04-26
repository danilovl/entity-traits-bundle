<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface FullNameAwareInterface
{
    public function getFullName(): string;
}
