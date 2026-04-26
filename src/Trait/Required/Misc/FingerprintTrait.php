<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Misc;

use Doctrine\ORM\Mapping as ORM;

trait FingerprintTrait
{
    #[ORM\Column(length: 64, nullable: false)]
    protected string $fingerprint;

    public function getFingerprint(): string
    {
        return $this->fingerprint;
    }

    public function setFingerprint(string $fingerprint): static
    {
        $this->fingerprint = $fingerprint;

        return $this;
    }
}
