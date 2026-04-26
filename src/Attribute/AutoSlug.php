<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

#[Attribute(Attribute::TARGET_CLASS | Attribute::TARGET_PROPERTY)]
final class AutoSlug
{
    public function __construct(
        public string $from = 'name',
        public bool $unique = true,
        public bool $regenerateOnChange = false,
    ) {}
}
