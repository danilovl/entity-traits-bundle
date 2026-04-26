<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Audit;

interface AuthorAwareInterface
{
    public function getAuthor(): ?object;

    public function setAuthor(?object $author): static;
}
