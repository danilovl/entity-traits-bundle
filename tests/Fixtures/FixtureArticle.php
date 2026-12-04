<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\{
    SoftDeletableInterface,
    TimestampableInterface
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Content\NameTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Counter\ViewsCountTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Misc\TagsTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\SlugTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Status\{
    ActiveTrait,
    FeaturedTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\{
    PublishedAtTrait,
    SoftDeletableTrait,
    TimestampableTrait
};
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
#[ORM\Table(name: 'fixture_articles')]
final class FixtureArticle implements TimestampableInterface, SoftDeletableInterface
{
    use IdTrait;
    use NameTrait;
    use SlugTrait;
    use ActiveTrait;
    use FeaturedTrait;
    use ViewsCountTrait;
    use TagsTrait;
    use PublishedAtTrait;
    use TimestampableTrait;
    use SoftDeletableTrait;
}
