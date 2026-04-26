<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoUlid;
use Symfony\Component\Uid\Ulid;

final class FixtureAutoUlid
{
    #[AutoUlid]
    public ?Ulid $ulid = null;
}
