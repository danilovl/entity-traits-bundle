<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Misc;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait EncryptedPayloadTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: false)]
    protected string $encryptedPayload;

    public function getEncryptedPayload(): string
    {
        return $this->encryptedPayload;
    }

    public function setEncryptedPayload(string $encryptedPayload): static
    {
        $this->encryptedPayload = $encryptedPayload;

        return $this;
    }
}
