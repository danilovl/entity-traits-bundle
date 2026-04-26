<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Counter;

use Doctrine\ORM\Mapping as ORM;

trait CommentsCountTrait
{
    #[ORM\Column(nullable: true, options: ['default' => 0])]
    protected ?int $commentsCount = null;

    public function getCommentsCount(): ?int
    {
        return $this->commentsCount;
    }

    public function setCommentsCount(?int $commentsCount): static
    {
        $this->commentsCount = $commentsCount;

        return $this;
    }

    public function incrementCommentsCount(int $by = 1): static
    {
        $this->commentsCount = ($this->commentsCount ?? 0) + $by;

        return $this;
    }

    public function decrementCommentsCount(int $by = 1): static
    {
        $this->commentsCount = ($this->commentsCount ?? 0) - $by;

        return $this;
    }
}
