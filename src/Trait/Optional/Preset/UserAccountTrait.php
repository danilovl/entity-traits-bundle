<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Preset;

use Danilovl\EntityTraitsBundle\Trait\Optional\Contact\EmailTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\Identity\UuidTrait;
use Danilovl\EntityTraitsBundle\Trait\Optional\People\{
    AvatarTrait,
    FirstNameTrait,
    LastNameTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Status\{
    EnabledTrait,
    VerifiedTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Geographic\{
    LocaleTrait,
    TimezoneTrait
};
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\{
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
