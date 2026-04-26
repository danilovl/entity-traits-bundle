<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Identity;

use Symfony\Component\Uid\Uuid;

interface UuidAwareInterface extends IdAwareInterface
{
    public function getId(): ?Uuid;
}
