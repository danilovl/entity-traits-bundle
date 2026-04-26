<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;

trait ChecksumTrait
{
    #[ORM\Column(length: 64, nullable: true)]
    protected ?string $checksum = null;

    public function getChecksum(): ?string
    {
        return $this->checksum;
    }

    public function setChecksum(?string $checksum): static
    {
        $this->checksum = $checksum;

        return $this;
    }
}
