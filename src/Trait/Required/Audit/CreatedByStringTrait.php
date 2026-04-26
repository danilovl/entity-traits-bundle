<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

use Doctrine\ORM\Mapping as ORM;

trait CreatedByStringTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $createdBy;

    public function getCreatedBy(): string
    {
        return $this->createdBy;
    }

    public function setCreatedBy(string $createdBy): static
    {
        $this->createdBy = $createdBy;

        return $this;
    }
}
