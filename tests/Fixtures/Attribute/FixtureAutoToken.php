<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Attribute;

use Danilovl\EntityTraitsBundle\Attribute\AutoToken;
use Danilovl\EntityTraitsBundle\Trait\Optional\Misc\TokenTrait;

final class FixtureAutoToken
{
    use TokenTrait;

    #[AutoToken(length: 16)]
    public string $apiKey = '';
}
