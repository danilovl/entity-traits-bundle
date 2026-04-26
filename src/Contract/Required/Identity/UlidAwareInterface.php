<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Identity;

use Symfony\Component\Uid\Ulid;

interface UlidAwareInterface extends IdAwareInterface
{
    public function getId(): Ulid;
}
