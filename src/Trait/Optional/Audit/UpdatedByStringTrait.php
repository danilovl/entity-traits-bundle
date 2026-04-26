<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Audit;

use Doctrine\ORM\Mapping as ORM;

trait UpdatedByStringTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $updatedBy = null;

    public function getUpdatedBy(): ?string
    {
        return $this->updatedBy;
    }

    public function setUpdatedBy(?string $updatedBy): static
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
}
