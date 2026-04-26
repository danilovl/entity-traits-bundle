<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

/**
 * Generates an identifier on prePersist using the strategy configured via
 * danilovl_entity_traits.identity.default_strategy (uuid | ulid).
 *
 * Useful when you want a secondary non-PK identifier whose type is determined
 * centrally by bundle config rather than being hardcoded per entity.
 *
 * @example
 *   #[AutoIdentifier(property: 'externalId')]
 *   class Article { private ?object $externalId = null; }
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY)]
final class AutoIdentifier
{
    public function __construct(
        public string $property = 'id',
    ) {}
}
