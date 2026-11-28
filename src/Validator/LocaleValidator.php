<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Validator;

use Symfony\Component\Intl\Locales;
use Symfony\Component\Validator\{
    Constraint,
    ConstraintValidator
};
use Symfony\Component\Validator\Exception\{
    UnexpectedTypeException,
    UnexpectedValueException
};

final class LocaleValidator extends ConstraintValidator
{
    public function validate(mixed $value, Constraint $constraint): void
    {
        if (!$constraint instanceof Locale) {
            throw new UnexpectedTypeException($constraint, Locale::class);
        }

        if ($value === null || $value === '') {
            return;
        }

        if (!is_string($value)) {
            throw new UnexpectedValueException($value, 'string');
        }

        $candidate = str_replace('-', '_', $value);
        $exists = Locales::exists($candidate);

        if (!$exists) {
            $this->context->buildViolation($constraint->message)
                ->setParameter('{{ value }}', $value)
                ->addViolation();
        }
    }
}
