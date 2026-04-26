<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Misc;

use Danilovl\EntityTraitsBundle\Contract\Optional\Misc\TagsAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Misc\TagsTrait;

final class FixtureTaggable implements TagsAwareInterface
{
    use TagsTrait;
}
