<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Media;

use Doctrine\ORM\Mapping as ORM;

trait AltTextTrait
{
    #[ORM\Column(length: 500, nullable: false)]
    protected string $altText = '';

    public function getAltText(): string
    {
        return $this->altText;
    }

    public function setAltText(string $altText): static
    {
        $this->altText = $altText;

        return $this;
    }
}
