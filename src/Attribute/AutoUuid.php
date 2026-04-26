<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

/**
 * Marks a property whose value should be auto-generated as a UUID v7 on prePersist
 * when not already set. Useful for non-PK uuid columns.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY)]
final class AutoUuid
{
    public function __construct(
        public string $property = 'uuid',
    ) {}
}
