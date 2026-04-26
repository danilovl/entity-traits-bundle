<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Preset;

use Danilovl\EntityTraitsBundle\Trait\Required\Audit\BlameableTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Contact\AddressTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Content\{
    DescriptionTrait,
    NameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Timestampable\{
    EndAtTrait,
    StartAtTrait,
    TimestampableTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Geographic\LocationTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Identity\IdTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Media\ImageTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Seo\SlugTrait;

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
