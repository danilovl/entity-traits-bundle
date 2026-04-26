<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Status;

interface FeaturedAwareInterface
{
    public function isFeatured(): ?bool;

    public function setFeatured(?bool $featured): static;
}
