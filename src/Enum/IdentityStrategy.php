<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Enum;

enum IdentityStrategy: string
{
    case Int = 'int';
    case Uuid = 'uuid';
    case Ulid = 'ulid';
}
