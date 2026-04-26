<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait ErrorsCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $errorsCount = null;

    public function getErrorsCount(): ?int
    {
        return $this->errorsCount;
    }

    public function setErrorsCount(?int $errorsCount): static
    {
        $this->errorsCount = $errorsCount;

        return $this;
    }

    public function incrementErrorsCount(int $by = 1): static
    {
        $this->errorsCount = ($this->errorsCount ?? 0) + $by;

        return $this;
    }

    public function decrementErrorsCount(int $by = 1): static
    {
        $this->errorsCount = ($this->errorsCount ?? 0) - $by;

        return $this;
    }
}
