<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Audit;

use Danilovl\EntityTraitsBundle\Contract\Optional\Audit\{
    IpAddressAwareInterface,
    UserAgentAwareInterface
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Audit\{
    IpAddressTrait,
    UserAgentTrait
};

final class FixtureRequestContext implements IpAddressAwareInterface, UserAgentAwareInterface
{
    use IpAddressTrait;
    use UserAgentTrait;
}
