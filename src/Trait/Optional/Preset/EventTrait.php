<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Preset;

use Danilovl\EntityTraitsBundle\Trait\Optional\Audit\BlameableTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Contact\AddressTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Content\{
    DescriptionTrait,
    NameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\{
    EndAtTrait,
    StartAtTrait,
    TimestampableTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Geographic\LocationTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Media\ImageTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Seo\SlugTrait;

trait EventTrait
{
    use IdTrait;
    use NameTrait;
    use SlugTrait;
    use DescriptionTrait;
    use StartAtTrait;
    use EndAtTrait;
    use LocationTrait;
    use AddressTrait;
    use ImageTrait;
    use TimestampableTrait;
    use BlameableTrait;
}
