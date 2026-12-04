<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class Isbn extends Constraint
{
    public string $message = 'Value "{{ value }}" is not a valid ISBN.';

    public bool $allowIsbn10 = true;

    public bool $allowIsbn13 = true;

    public function __construct(
        ?array $options = null,
        ?bool $allowIsbn10 = null,
        ?bool $allowIsbn13 = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options ?? [], $groups, $payload);

        if ($allowIsbn10 !== null) {
            $this->allowIsbn10 = $allowIsbn10;
        }

        if ($allowIsbn13 !== null) {
            $this->allowIsbn13 = $allowIsbn13;
        }
    }
}
