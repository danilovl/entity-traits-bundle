<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

/**
 * Marks a property whose value should be auto-generated as a cryptographically
 * random hex token on prePersist when not already set.
 *
 * @example
 *   #[AutoToken(length: 32)]
 *   protected string $token;
 */
#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY)]
final class AutoToken
{
    public function __construct(
        public string $property = 'token',
        public int $length = 32,
    ) {}
}
