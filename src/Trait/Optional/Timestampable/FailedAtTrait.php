<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait FailedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $failedAt = null;

    public function getFailedAt(): ?DateTimeImmutable
    {
        return $this->failedAt;
    }

    public function setFailedAt(?DateTimeImmutable $failedAt): static
    {
        $this->failedAt = $failedAt;

        return $this;
    }
}
