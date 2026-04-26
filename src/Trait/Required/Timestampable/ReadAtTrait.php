<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ReadAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $readAt;

    public function getReadAt(): DateTimeImmutable
    {
        return $this->readAt;
    }

    public function setReadAt(DateTimeImmutable $readAt): static
    {
        $this->readAt = $readAt;

        return $this;
    }
}
