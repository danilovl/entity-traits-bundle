<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Media;

use Doctrine\ORM\Mapping as ORM;

trait CaptionTrait
{
    #[ORM\Column(length: 500, nullable: true)]
    protected ?string $caption = null;

    public function getCaption(): ?string
    {
        return $this->caption;
    }

    public function setCaption(?string $caption): static
    {
        $this->caption = $caption;

        return $this;
    }
}
