<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface ModelAwareInterface
{
    public function getModel(): ?string;

    public function setModel(?string $model): static;
}
