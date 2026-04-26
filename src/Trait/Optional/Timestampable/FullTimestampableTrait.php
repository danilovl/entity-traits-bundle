<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable;

trait FullTimestampableTrait
{
    use CreatedAtTrait;
    use UpdatedAtTrait;
    use DeletedAtTrait;
}
