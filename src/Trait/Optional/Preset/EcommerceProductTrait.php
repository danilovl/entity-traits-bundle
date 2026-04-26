<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Preset;

use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Media\ImageTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\SlugTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Status\{
    ActiveTrait,
    FeaturedTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Content\{
    DescriptionTrait,
    NameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Business\{
    PriceTrait,
    SkuTrait,
    StockTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\TimestampableTrait;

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
