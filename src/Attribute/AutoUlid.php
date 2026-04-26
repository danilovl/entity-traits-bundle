<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

/**
 * Marks a property whose value should be auto-generated as a ULID on prePersist
 * when not already set. Useful for non-PK ulid columns.
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY)]
final class AutoUlid
{
    public function __construct(
        public string $property = 'ulid',
    ) {}
}
