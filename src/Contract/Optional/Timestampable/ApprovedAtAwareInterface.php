<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable;

use DateTimeImmutable;

interface ApprovedAtAwareInterface
{
    public function getApprovedAt(): ?DateTimeImmutable;

    public function setApprovedAt(?DateTimeImmutable $approvedAt): static;

    public function isApproved(): bool;

    public function approve(): static;

    public function disapprove(): static;
}
