<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Preset;

use Danilovl\EntityTraitsBundle\Trait\Required\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Media\ImageTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Seo\SlugTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Status\{
    ActiveTrait,
    FeaturedTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Content\{
    DescriptionTrait,
    NameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Business\{
    PriceTrait,
    SkuTrait,
    StockTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Timestampable\TimestampableTrait;

trait EcommerceProductTrait
{
    use IdTrait;
    use NameTrait;
    use SlugTrait;
    use DescriptionTrait;
    use SkuTrait;
    use PriceTrait;
    use StockTrait;
    use ImageTrait;
    use ActiveTrait;
    use FeaturedTrait;
    use TimestampableTrait;
}
