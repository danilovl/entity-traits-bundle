<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

use DateTimeImmutable;

interface BirthdayAwareInterface
{
    public function getBirthday(): ?DateTimeImmutable;

    public function setBirthday(?DateTimeImmutable $birthday): static;

    public function getAge(?DateTimeImmutable $now = null): ?int;
}
