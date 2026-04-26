<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Counter;

interface DownloadsCountAwareInterface
{
    public function getDownloadsCount(): ?int;

    public function setDownloadsCount(?int $downloadsCount): static;

    public function incrementDownloadsCount(int $by = 1): static;

    public function decrementDownloadsCount(int $by = 1): static;
}
