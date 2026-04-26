<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait NextBillingAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $nextBillingAt = null;

    public function getNextBillingAt(): ?DateTimeImmutable
    {
        return $this->nextBillingAt;
    }

    public function setNextBillingAt(?DateTimeImmutable $nextBillingAt): static
    {
        $this->nextBillingAt = $nextBillingAt;

        return $this;
    }
}
