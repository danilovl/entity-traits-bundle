<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class Timezone extends Constraint
{
    public string $message = 'Value "{{ value }}" is not a valid IANA timezone identifier.';

    public function __construct(
        ?array $options = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options ?? [], $groups, $payload);
    }
}
