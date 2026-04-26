<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\People;

interface PronounsAwareInterface
{
    public function getPronouns(): string;

    public function setPronouns(string $pronouns): static;
}
