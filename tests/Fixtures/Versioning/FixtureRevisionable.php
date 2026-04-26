<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Versioning;

use Danilovl\EntityTraitsBundle\Contract\Optional\Versioning\RevisionAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Versioning\RevisionTrait;

final class FixtureRevisionable implements RevisionAwareInterface
{
    use RevisionTrait;
}
