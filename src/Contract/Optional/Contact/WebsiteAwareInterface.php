<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Contact;

interface WebsiteAwareInterface
{
    public function getWebsite(): ?string;

    public function setWebsite(?string $website): static;
}
