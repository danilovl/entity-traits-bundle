<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ApprovedAtTrait
{
    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $approvedAt = null;

    public function getApprovedAt(): ?DateTimeImmutable
    {
        return $this->approvedAt;
    }

    public function setApprovedAt(?DateTimeImmutable $approvedAt): static
    {
        $this->approvedAt = $approvedAt;

        return $this;
    }

    public function isApproved(): bool
    {
        return $this->approvedAt !== null;
    }

    public function approve(): static
    {
        $this->approvedAt = new DateTimeImmutable;

        return $this;
    }

    public function disapprove(): static
    {
        $this->approvedAt = null;

        return $this;
    }
}
