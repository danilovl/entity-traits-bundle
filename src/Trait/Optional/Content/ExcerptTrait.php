<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Content;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ExcerptTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: true)]
    protected ?string $excerpt = null;

    public function getExcerpt(): ?string
    {
        return $this->excerpt;
    }

    public function setExcerpt(?string $excerpt): static
    {
        $this->excerpt = $excerpt;

        return $this;
    }
}
