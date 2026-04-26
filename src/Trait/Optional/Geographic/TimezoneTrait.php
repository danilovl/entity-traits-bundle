<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geographic;

use Doctrine\ORM\Mapping as ORM;

trait TimezoneTrait
{
    #[ORM\Column(length: 64, nullable: true)]
    protected ?string $timezone = null;

    public function getTimezone(): ?string
    {
        return $this->timezone;
    }

    public function setTimezone(?string $timezone): static
    {
        $this->timezone = $timezone;

        return $this;
    }
}
