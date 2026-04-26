<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Business;

use DateTimeImmutable;

interface DiscountAwareInterface
{
    public function getDiscount(): ?int;

    public function setDiscount(?int $discount): static;

    public function getDiscountUntil(): ?DateTimeImmutable;

    public function setDiscountUntil(?DateTimeImmutable $discountUntil): static;

    public function isDiscountActive(?DateTimeImmutable $now = null): bool;
}
