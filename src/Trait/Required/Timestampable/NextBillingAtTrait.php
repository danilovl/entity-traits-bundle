<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait NextBillingAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: false)]
    protected DateTimeImmutable $nextBillingAt;

    public function getNextBillingAt(): DateTimeImmutable
    {
        return $this->nextBillingAt;
    }

    public function setNextBillingAt(DateTimeImmutable $nextBillingAt): static
    {
        $this->nextBillingAt = $nextBillingAt;

        return $this;
    }
}
