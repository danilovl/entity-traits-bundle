<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Preset;

use Danilovl\EntityTraitsBundle\Trait\Required\Contact\EmailTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\Identity\UuidTrait;
use Danilovl\EntityTraitsBundle\Trait\Required\People\{
    AvatarTrait,
    FirstNameTrait,
    LastNameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Status\{
    EnabledTrait,
    VerifiedTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Geographic\{
    LocaleTrait,
    TimezoneTrait
};
use Danilovl\EntityTraitsBundle\Trait\Required\Timestampable\{
    LastLoginAtTrait,
    SoftDeletableTrait,
    TimestampableTrait
};

trait UserAccountTrait
{
    use UuidTrait;
    use EmailTrait;
    use FirstNameTrait;
    use LastNameTrait;
    use AvatarTrait;
    use LocaleTrait;
    use TimezoneTrait;
    use EnabledTrait;
    use VerifiedTrait;
    use LastLoginAtTrait;
    use TimestampableTrait;
    use SoftDeletableTrait;
}
