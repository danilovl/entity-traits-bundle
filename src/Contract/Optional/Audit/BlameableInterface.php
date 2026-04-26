<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface BlameableInterface extends CreatedByAwareInterface, UpdatedByAwareInterface {}
