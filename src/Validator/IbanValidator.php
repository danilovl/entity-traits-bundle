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

final class IbanValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof Iban) {
            throw new UnexpectedTypeException($constraint, Iban::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $normalized = mb_strtoupper(preg_replace('/\s+/', '', $value) ?? '');

        if (preg_match('/^[A-Z]{2}\d{2}[A-Z0-9]{11,30}$/', $normalized) !== 1) {
            $this->fail($constraint, $value);

            return;
        }

        // Move first 4 chars to the end, then convert letters to digits (A=10..Z=35).
        $rearranged = mb_substr($normalized, 4) . mb_substr($normalized, 0, 4);
        $numeric = '';
        foreach (mb_str_split($rearranged) as $char) {
            $numeric .= ctype_alpha($char) ? (string) (ord($char) - 55) : $char;
        }

        // Compute mod-97 over the (potentially huge) numeric string in chunks.
        $remainder = '';
        foreach (mb_str_split($numeric, 9) as $chunk) {
            $remainder = (string) (((int) ($remainder . $chunk)) % 97);
        }

        if ($remainder !== '1') {
            $this->fail($constraint, $value);
        }
    }

    private function fail(Iban $constraint, string $value): void
    {
        $this->context->buildViolation($constraint->message)
            ->setParameter('{{ value }}', $value)
            ->addViolation();
    }
}
