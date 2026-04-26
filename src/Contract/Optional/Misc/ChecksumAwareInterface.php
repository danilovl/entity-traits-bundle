<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Misc;

interface ChecksumAwareInterface
{
    public function getChecksum(): ?string;

    public function setChecksum(?string $checksum): static;
}
