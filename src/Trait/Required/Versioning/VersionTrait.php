<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Versioning;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait VersionTrait
{
    #[ORM\Version]
    #[ORM\Column(type: Types::INTEGER, nullable: false, options: ['default' => 1])]
    protected int $version = 1;

    public function getVersion(): int
    {
        return $this->version;
    }

    public function setVersion(int $version): static
    {
        $this->version = $version;

        return $this;
    }
}
