<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Misc;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait EncryptedPayloadTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $encryptedPayload = null;

    public function getEncryptedPayload(): ?string
    {
        return $this->encryptedPayload;
    }

    public function setEncryptedPayload(?string $encryptedPayload): static
    {
        $this->encryptedPayload = $encryptedPayload;

        return $this;
    }
}
