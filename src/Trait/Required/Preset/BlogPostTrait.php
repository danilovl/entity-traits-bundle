<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Preset;

use Danilovl\EntityTraitsBundle\Trait\Required\Audit\BlameableTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Counter\ViewsCountTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Seo\{
    MetaTrait,
    SlugTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Content\{
    ContentTrait,
    ExcerptTrait,
    TitleTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Timestampable\{
    PublishedAtTrait,
    TimestampableTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Status\FeaturedTrait;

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
