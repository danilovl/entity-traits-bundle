<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Seo;

use Danilovl\EntityTraitsBundle\Contract\Optional\Seo\SlugAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Content\NameTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\SlugTrait;

final class FixtureSluggable implements SlugAwareInterface
{
    use SlugTrait;
    use NameTrait;
}
