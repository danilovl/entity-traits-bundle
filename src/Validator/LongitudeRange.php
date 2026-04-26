<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class LongitudeRange extends Constraint
{
    public string $message = 'Longitude must be between -180 and 180, got {{ value }}.';

    public function __construct(?array $options = null, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct($options ?? [], $groups, $payload);
    }
}
