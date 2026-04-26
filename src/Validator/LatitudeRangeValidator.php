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

final class LatitudeRangeValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof LatitudeRange) {
            throw new UnexpectedTypeException($constraint, LatitudeRange::class);
        }

        if ($value === null) {
            return;
        }

        if (!is_numeric($value)) {
            throw new UnexpectedValueException($value, 'numeric');
        }

        $float = (float) $value;
        if ($float < -90.0 || $float > 90.0) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', (string) $value)
                ->addViolation();
        }
    }
}
