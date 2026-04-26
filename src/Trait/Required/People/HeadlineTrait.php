<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\People;

use Doctrine\ORM\Mapping as ORM;

trait HeadlineTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $headline;

    public function getHeadline(): string
    {
        return $this->headline;
    }

    public function setHeadline(string $headline): static
    {
        $this->headline = $headline;

        return $this;
    }
}
