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

/**
 * Format-only EU VAT validation. Per-country pattern check — does NOT call VIES.
 */
final class VatNumberValidator extends ConstraintValidator
{
    /** @var array<string, string> */
    private const array PATTERNS = [
        'AT' => '/^U\d{8}$/',
        'BE' => '/^0\d{9}$/',
        'BG' => '/^\d{9,10}$/',
        'CY' => '/^\d{8}[A-Z]$/',
        'CZ' => '/^\d{8,10}$/',
        'DE' => '/^\d{9}$/',
        'DK' => '/^\d{8}$/',
        'EE' => '/^\d{9}$/',
        'EL' => '/^\d{9}$/',
        'ES' => '/^[A-Z0-9]\d{7}[A-Z0-9]$/',
        'FI' => '/^\d{8}$/',
        'FR' => '/^[A-Z0-9]{2}\d{9}$/',
        'GB' => '/^(\d{9}|\d{12}|GD\d{3}|HA\d{3})$/',
        'HR' => '/^\d{11}$/',
        'HU' => '/^\d{8}$/',
        'IE' => '/^\d[A-Z0-9+*]\d{5}[A-Z]{1,2}$/',
        'IT' => '/^\d{11}$/',
        'LT' => '/^(\d{9}|\d{12})$/',
        'LU' => '/^\d{8}$/',
        'LV' => '/^\d{11}$/',
        'MT' => '/^\d{8}$/',
        'NL' => '/^\d{9}B\d{2}$/',
        'PL' => '/^\d{10}$/',
        'PT' => '/^\d{9}$/',
        'RO' => '/^\d{2,10}$/',
        'SE' => '/^\d{12}$/',
        'SI' => '/^\d{8}$/',
        'SK' => '/^\d{10}$/',
    ];

    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof VatNumber) {
            throw new UnexpectedTypeException($constraint, VatNumber::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $normalized = mb_strtoupper(preg_replace('/\s+/', '', $value) ?? '');

        if (mb_strlen($normalized) < 4) {
            $this->fail($constraint, $value);

            return;
        }

        $country = mb_substr($normalized, 0, 2);
        $rest = mb_substr($normalized, 2);

        if (!isset(self::PATTERNS[$country])) {
            $this->fail($constraint, $value);

            return;
        }

        if (preg_match(self::PATTERNS[$country], $rest) !== 1) {
            $this->fail($constraint, $value);
        }
    }

    private function fail(VatNumber $constraint, string $value): void
    {
        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ value }}', $value)
            ->addViolation();
    }
}
