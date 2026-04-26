<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Enum;

enum RobotsDirective: string
{
    case Index = 'index';
    case NoIndex = 'noindex';
    case Follow = 'follow';
    case NoFollow = 'nofollow';
    case IndexFollow = 'index, follow';
    case NoIndexNoFollow = 'noindex, nofollow';
    case NoArchive = 'noarchive';
    case NoSnippet = 'nosnippet';
}
