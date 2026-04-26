<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait ErrorsCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $errorsCount = 0;

    public function getErrorsCount(): int
    {
        return $this->errorsCount;
    }

    public function setErrorsCount(int $errorsCount): static
    {
        $this->errorsCount = $errorsCount;

        return $this;
    }

    public function incrementErrorsCount(int $by = 1): static
    {
        $this->errorsCount += $by;

        return $this;
    }

    public function decrementErrorsCount(int $by = 1): static
    {
        $this->errorsCount -= $by;

        return $this;
    }
}
