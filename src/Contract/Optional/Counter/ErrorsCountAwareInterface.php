<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface ErrorsCountAwareInterface
{
    public function getErrorsCount(): ?int;

    public function setErrorsCount(?int $errorsCount): static;

    public function incrementErrorsCount(int $by = 1): static;

    public function decrementErrorsCount(int $by = 1): static;
}
