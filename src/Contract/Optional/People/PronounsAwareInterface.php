<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\People;

interface PronounsAwareInterface
{
    public function getPronouns(): ?string;

    public function setPronouns(?string $pronouns): static;
}
