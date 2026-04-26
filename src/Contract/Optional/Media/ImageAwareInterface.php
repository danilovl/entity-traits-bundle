<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface ImageAwareInterface
{
    public function getImage(): ?string;

    public function setImage(?string $image): static;

    public function getImageAlt(): ?string;

    public function setImageAlt(?string $imageAlt): static;
}
