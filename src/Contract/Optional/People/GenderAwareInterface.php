<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

use Danilovl\EntityTraitsBundle\Enum\Gender;

interface GenderAwareInterface
{
    public function getGender(): ?Gender;

    public function setGender(?Gender $gender): static;
}
