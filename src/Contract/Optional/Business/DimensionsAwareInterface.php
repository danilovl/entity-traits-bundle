<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

interface DimensionsAwareInterface
{
    public function getWidth(): ?float;

    public function setWidth(?float $width): static;

    public function getHeight(): ?float;

    public function setHeight(?float $height): static;

    public function getDepth(): ?float;

    public function setDepth(?float $depth): static;
}
