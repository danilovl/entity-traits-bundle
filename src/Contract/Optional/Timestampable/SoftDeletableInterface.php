<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

/**
 * Marker interface picked up by SoftDeleteFilter and SoftDeletableListener.
 * Implement on any entity that uses DeletedAtTrait.
 */
interface SoftDeletableInterface extends DeletedAtAwareInterface {}
