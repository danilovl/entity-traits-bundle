<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Identity;

use Symfony\Component\Uid\Ulid;

interface UlidAwareInterface extends IdAwareInterface
{
    public function getId(): ?Ulid;
}
