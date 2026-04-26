<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\ArchivedAtAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\ArchivedAtTrait;

final class FixtureArchivable implements ArchivedAtAwareInterface
{
    use ArchivedAtTrait;
}
