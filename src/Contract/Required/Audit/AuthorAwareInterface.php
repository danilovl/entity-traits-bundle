<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Audit;

interface AuthorAwareInterface
{
    public function getAuthor(): object;

    public function setAuthor(object $author): static;
}
