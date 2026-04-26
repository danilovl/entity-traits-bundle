<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Audit;

use Danilovl\EntityTraitsBundle\Contract\Optional\Audit\BlameableInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Audit\BlameableTrait;

final class FixtureBlameable implements BlameableInterface
{
    use BlameableTrait;
}
