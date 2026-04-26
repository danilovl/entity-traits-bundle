<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Status;

use Danilovl\EntityTraitsBundle\Contract\Optional\Status\ActiveAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Status\ActiveTrait;

final class FixtureActive implements ActiveAwareInterface
{
    use ActiveTrait;
}
