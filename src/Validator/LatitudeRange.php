<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class LatitudeRange extends Constraint
{
    public string $message = 'Latitude must be between -90 and 90, got {{ value }}.';

    public function __construct(?array $options = null, ?array $groups = null, mixed $payload = null)
    {
        parent::__construct($options ?? [], $groups, $payload);
    }
}
