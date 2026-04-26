<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait AudioTrait
{
    #[ORM\Column(length: 2_048, nullable: false)]
    protected string $audio = '';

    public function getAudio(): string
    {
        return $this->audio;
    }

    public function setAudio(string $audio): static
    {
        $this->audio = $audio;

        return $this;
    }
}
