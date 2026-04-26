<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait VideoTrait
{
    #[ORM\Column(length: 500, nullable: false)]
    protected string $videoUrl;

    #[ORM\Column(length: 50, nullable: false)]
    protected string $videoProvider;

    public function getVideoUrl(): string
    {
        return $this->videoUrl;
    }

    public function setVideoUrl(string $videoUrl): static
    {
        $this->videoUrl = $videoUrl;

        return $this;
    }

    public function getVideoProvider(): string
    {
        return $this->videoProvider;
    }

    public function setVideoProvider(string $videoProvider): static
    {
        $this->videoProvider = $videoProvider;

        return $this;
    }
}
