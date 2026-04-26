<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Timestampable;

use DateTimeImmutable;

interface PublishedAtAwareInterface
{
    public function getPublishedAt(): DateTimeImmutable;

    public function setPublishedAt(DateTimeImmutable $publishedAt): static;

    public function isPublished(): bool;

    public function publish(): static;

    public function unpublish(): static;
}
