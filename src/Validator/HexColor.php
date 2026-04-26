<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class HexColor extends Constraint
{
    public string $message = 'Value "{{ value }}" is not a valid hex color (e.g. #1A2B3C or #FFF).';

    public bool $allowShort = true;

    public function __construct(
        ?array $options = null,
        ?bool $allowShort = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options ?? [], $groups, $payload);

        if ($allowShort !== null) {
            $this->allowShort = $allowShort;
        }
    }
}
