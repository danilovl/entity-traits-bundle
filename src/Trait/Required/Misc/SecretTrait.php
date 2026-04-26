<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Misc;

use Doctrine\ORM\Mapping as ORM;

trait SecretTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $secret;

    public function getSecret(): string
    {
        return $this->secret;
    }

    public function setSecret(string $secret): static
    {
        $this->secret = $secret;

        return $this;
    }
}
