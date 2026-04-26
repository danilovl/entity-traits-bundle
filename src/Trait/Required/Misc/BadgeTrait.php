<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Misc;

use Doctrine\ORM\Mapping as ORM;

trait BadgeTrait
{
    #[ORM\Column(length: 100, nullable: false)]
    protected string $badge;

    public function getBadge(): string
    {
        return $this->badge;
    }

    public function setBadge(string $badge): static
    {
        $this->badge = $badge;

        return $this;
    }
}
