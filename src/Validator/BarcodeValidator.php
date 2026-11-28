<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Symfony\Component\Validator\{
    Constraint,
    ConstraintValidator
};
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};

final class BarcodeValidator extends ConstraintValidator
{
    /** @var array<string, int> */
    private const array LENGTHS = [
        Barcode::TYPE_EAN8 => 8,
        Barcode::TYPE_EAN13 => 13,
        Barcode::TYPE_UPC_A => 12,
        Barcode::TYPE_GTIN14 => 14,
    ];

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof Barcode) {
            throw new UnexpectedTypeException($constraint, Barcode::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $clean = preg_replace('/\s+/', '', $value) ?? '';

        if (preg_match('/^\d+$/', $clean) !== 1) {
            $this->fail($constraint, $value, 'numeric');

            return;
        }

        foreach ($constraint->types as $type) {
            if (!isset(self::LENGTHS[$type])) {
                continue;
            }
            $isValid = mb_strlen($clean) === self::LENGTHS[$type] && $this->hasValidChecksum($clean);
            if ($isValid) {
                return;
            }
        }

        $this->fail($constraint, $value, implode('/', $constraint->types));
    }

    private function hasValidChecksum(string $digits): bool
    {
        $length = mb_strlen($digits);
        $sum = 0;
        for ($i = 0; $i < $length - 1; $i++) {
            $weight = ($length - $i) % 2 === 0 ? 3 : 1;
            $sum += ((int) $digits[$i]) * $weight;
        }
        $check = (10 - ($sum % 10)) % 10;
        $index = $length - 1;

        return $check === (int) $digits[$index];
    }

    private function fail(Barcode $constraint, string $value, string $type): void
    {
        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ value }}', $value)
            ->setParameter('{{ type }}', $type)
            ->addViolation();
    }
}
