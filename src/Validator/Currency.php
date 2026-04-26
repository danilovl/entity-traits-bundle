<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class Currency extends Constraint
{
    public string $message = 'Value "{{ value }}" is not a valid ISO 4217 currency code.';

    public function __construct(
        ?array $options = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options ?? [], $groups, $payload);
    }
}
