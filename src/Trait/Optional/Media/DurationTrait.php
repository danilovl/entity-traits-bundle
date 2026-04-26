<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Media;

use Doctrine\ORM\Mapping as ORM;

trait DurationTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $duration = null;

    public function getDuration(): ?int
    {
        return $this->duration;
    }

    public function setDuration(?int $duration): static
    {
        $this->duration = $duration;

        return $this;
    }
}
