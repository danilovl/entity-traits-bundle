<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Attribute;
use Symfony\Component\Validator\Constraint;

#[Attribute(Attribute::TARGET_PROPERTY | Attribute::TARGET_METHOD)]
final class Barcode extends Constraint
{
    public const string TYPE_EAN8 = 'ean8';
    public const string TYPE_EAN13 = 'ean13';
    public const string TYPE_UPC_A = 'upc_a';
    public const string TYPE_GTIN14 = 'gtin14';

    public string $message = 'Value "{{ value }}" is not a valid {{ type }} barcode.';

    /** @var list<string> */
    public array $types = [self::TYPE_EAN8, self::TYPE_EAN13, self::TYPE_UPC_A, self::TYPE_GTIN14];

    /**
     * @param array<string, mixed>|null $options
     * @param list<string>|null $types
     * @param list<string>|null $groups
     */
    public function __construct(
        ?array $options = null,
        ?array $types = null,
        ?array $groups = null,
        mixed $payload = null,
    ) {
        parent::__construct($options ?? [], $groups, $payload);

        if ($types !== null) {
            $this->types = $types;
        }
    }
}
