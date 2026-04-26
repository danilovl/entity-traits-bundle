<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

trait BlameableTrait
{
    use CreatedByTrait;
    use UpdatedByTrait;
}
