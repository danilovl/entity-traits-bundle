<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Versioning;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait VersionTrait
{
    #[ORM\Version]
    #[ORM\Column(type: Types::INTEGER, nullable: true, options: ['default' => 1])]
    protected ?int $version = null;

    public function getVersion(): ?int
    {
        return $this->version;
    }

    public function setVersion(?int $version): static
    {
        $this->version = $version;

        return $this;
    }
}
