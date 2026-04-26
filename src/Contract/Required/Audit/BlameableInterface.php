<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface BlameableInterface extends CreatedByAwareInterface, UpdatedByAwareInterface {}
