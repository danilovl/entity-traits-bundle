<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

trait BlameableTrait
{
    use CreatedByTrait;
    use UpdatedByTrait;
}
