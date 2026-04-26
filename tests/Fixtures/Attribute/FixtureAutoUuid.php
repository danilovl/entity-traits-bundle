<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoUuid;
use Symfony\Component\Uid\Uuid;

final class FixtureAutoUuid
{
    #[AutoUuid]
    public ?Uuid $uuid = null;
}
