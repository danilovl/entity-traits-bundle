<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Doctrine\ORM\Mapping as ORM;

trait AcademicDegreeTrait
{
    #[ORM\Column(length: 50, nullable: true)]
    protected ?string $degreeBefore = null;

    #[ORM\Column(length: 50, nullable: true)]
    protected ?string $degreeAfter = null;

    public function getDegreeBefore(): ?string
    {
        return $this->degreeBefore;
    }

    public function setDegreeBefore(?string $degreeBefore): static
    {
        $this->degreeBefore = $degreeBefore;

        return $this;
    }

    public function getDegreeAfter(): ?string
    {
        return $this->degreeAfter;
    }

    public function setDegreeAfter(?string $degreeAfter): static
    {
        $this->degreeAfter = $degreeAfter;

        return $this;
    }
}
