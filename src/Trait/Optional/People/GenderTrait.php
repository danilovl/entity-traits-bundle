<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Danilovl\EntityTraitsBundle\Enum\Gender;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait GenderTrait
{
    #[ORM\Column(type: Types::STRING, enumType: Gender::class, length: 16, nullable: true)]
    protected ?Gender $gender = null;

    public function getGender(): ?Gender
    {
        return $this->gender;
    }

    public function setGender(?Gender $gender): static
    {
        $this->gender = $gender;

        return $this;
    }
}
