<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait RetiredAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $retiredAt;

    public function getRetiredAt(): DateTimeImmutable
    {
        return $this->retiredAt;
    }

    public function setRetiredAt(DateTimeImmutable $retiredAt): static
    {
        $this->retiredAt = $retiredAt;

        return $this;
    }
}
