<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

trait FullTimestampableTrait
{
    use CreatedAtTrait;
    use UpdatedAtTrait;
    use DeletedAtTrait;
}
