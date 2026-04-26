<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Preset;

use Danilovl\EntityTraitsBundle\Trait\Optional\Audit\BlameableTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Counter\ViewsCountTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\{
    MetaTrait,
    SlugTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Content\{
    ContentTrait,
    ExcerptTrait,
    TitleTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\{
    PublishedAtTrait,
    TimestampableTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Status\FeaturedTrait;

/**
 * Preset for blog/article entities. Combines:
 * Id + Title + Slug + Excerpt + Content + Meta + PublishedAt + Featured +
 * ViewsCount + Timestamps + Blameable.
 */
trait BlogPostTrait
{
    use IdTrait;
    use TitleTrait;
    use SlugTrait;
    use ExcerptTrait;
    use ContentTrait;
    use MetaTrait;
    use PublishedAtTrait;
    use FeaturedTrait;
    use ViewsCountTrait;
    use TimestampableTrait;
    use BlameableTrait;
}
