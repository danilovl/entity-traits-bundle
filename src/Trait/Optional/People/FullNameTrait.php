<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Danilovl\EntityTraitsBundle\Contract\Optional\People\{
    AcademicDegreeAwareInterface,
    FirstNameAwareInterface,
    LastNameAwareInterface,
    MiddleNameAwareInterface
};

/**
 * Computed full name from FirstNameTrait + LastNameTrait + (optional) MiddleNameTrait
 * + (optional) AcademicDegreeTrait. The trait does NOT add columns; it relies on
 * the consumer entity already using those traits.
 *
 * Use the matching FullNameAwareInterface in your entity class.
 */
trait FullNameTrait
{
    /**
     * Returns the formatted full name.
     *
     * Pattern (parts skipped when null):
     *   "[degreeBefore] firstName middleName lastName[, degreeAfter]"
     */
    public function getFullName(): string
    {
        $parts = [];

        if ($this instanceof AcademicDegreeAwareInterface) {
            $degreeBefore = $this->getDegreeBefore();
            if ($degreeBefore !== null && $degreeBefore !== '') {
                $parts[] = $degreeBefore;
            }
        }

        if ($this instanceof FirstNameAwareInterface) {
            $firstName = $this->getFirstName();
            if ($firstName !== null && $firstName !== '') {
                $parts[] = $firstName;
            }
        }

        if ($this instanceof MiddleNameAwareInterface) {
            $middleName = $this->getMiddleName();
            if ($middleName !== null && $middleName !== '') {
                $parts[] = $middleName;
            }
        }

        if ($this instanceof LastNameAwareInterface) {
            $lastName = $this->getLastName();
            if ($lastName !== null && $lastName !== '') {
                $parts[] = $lastName;
            }
        }

        $name = implode(' ', $parts);

        if ($this instanceof AcademicDegreeAwareInterface) {
            $degreeAfter = $this->getDegreeAfter();
            if ($degreeAfter !== null && $degreeAfter !== '') {
                $name .= ', ' . $degreeAfter;
            }
        }

        return $name;
    }

    public function __toString(): string
    {
        return $this->getFullName();
    }
}
