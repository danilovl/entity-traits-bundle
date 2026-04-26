<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Media;

interface VideoAwareInterface
{
    public function getVideoUrl(): ?string;

    public function setVideoUrl(?string $videoUrl): static;

    public function getVideoProvider(): ?string;

    public function setVideoProvider(?string $videoProvider): static;
}
