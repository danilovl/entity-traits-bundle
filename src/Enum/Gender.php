<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Enum;

enum Gender: string
{
    case Male = 'male';
    case Female = 'female';
    case NonBinary = 'non_binary';
    case Other = 'other';
    case PreferNotToSay = 'prefer_not_to_say';
}
