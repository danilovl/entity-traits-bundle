<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Counter;

use Doctrine\ORM\Mapping as ORM;

trait CommentsCountTrait
{
    #[ORM\Column(nullable: false, options: ['default' => 0])]
    protected int $commentsCount = 0;

    public function getCommentsCount(): int
    {
        return $this->commentsCount;
    }

    public function setCommentsCount(int $commentsCount): static
    {
        $this->commentsCount = $commentsCount;

        return $this;
    }

    public function incrementCommentsCount(int $by = 1): static
    {
        $this->commentsCount += $by;

        return $this;
    }

    public function decrementCommentsCount(int $by = 1): static
    {
        $this->commentsCount -= $by;

        return $this;
    }
}
