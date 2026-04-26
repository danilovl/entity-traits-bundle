<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Contact;

use Doctrine\ORM\Mapping as ORM;

trait WebsiteTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $website = null;

    public function getWebsite(): ?string
    {
        return $this->website;
    }

    public function setWebsite(?string $website): static
    {
        $this->website = $website;

        return $this;
    }
}
