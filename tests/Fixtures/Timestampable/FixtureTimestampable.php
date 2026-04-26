<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\TimestampableInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\TimestampableTrait;

final class FixtureTimestampable implements TimestampableInterface
{
    use TimestampableTrait;
}
