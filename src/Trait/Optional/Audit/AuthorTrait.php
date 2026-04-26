<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Security\Core\User\UserInterface;

trait AuthorTrait
{
    #[ORM\ManyToOne(targetEntity: UserInterface::class)]
    #[ORM\JoinColumn(name: 'author_id', referencedColumnName: 'id', nullable: true, onDelete: 'SET NULL')]
    protected ?object $author = null;

    public function getAuthor(): ?object
    {
        return $this->author;
    }

    public function setAuthor(?object $author): static
    {
        $this->author = $author;

        return $this;
    }
}
