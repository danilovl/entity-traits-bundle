<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface FullNameAwareInterface
{
    public function getFullName(): string;
}
