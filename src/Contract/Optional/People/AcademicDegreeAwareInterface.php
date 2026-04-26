<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface AcademicDegreeAwareInterface
{
    public function getDegreeBefore(): ?string;

    public function setDegreeBefore(?string $degreeBefore): static;

    public function getDegreeAfter(): ?string;

    public function setDegreeAfter(?string $degreeAfter): static;
}
