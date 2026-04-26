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

final class LongitudeRangeValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof LongitudeRange) {
            throw new UnexpectedTypeException($constraint, LongitudeRange::class);
        }

        if ($value === null) {
            return;
        }

        if (!is_numeric($value)) {
            throw new UnexpectedValueException($value, 'numeric');
        }

        $float = (float) $value;
        if ($float < -180.0 || $float > 180.0) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', (string) $value)
                ->addViolation();
        }
    }
}
