<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Content;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait ContentTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: false)]
    protected string $content;

    public function getContent(): string
    {
        return $this->content;
    }

    public function setContent(string $content): static
    {
        $this->content = $content;

        return $this;
    }
}
