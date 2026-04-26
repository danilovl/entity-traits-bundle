<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Timestampable;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\PublishedAtAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\PublishedAtTrait;

final class FixturePublishable implements PublishedAtAwareInterface
{
    use PublishedAtTrait;
}
