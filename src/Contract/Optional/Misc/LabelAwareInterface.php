<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface LabelAwareInterface
{
    public function getLabel(): ?string;

    public function setLabel(?string $label): static;
}
