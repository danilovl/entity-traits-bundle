<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Audit;

use Doctrine\ORM\Mapping as ORM;

trait UpdatedByStringTrait
{
    #[ORM\Column(length: 255, nullable: false)]
    protected string $updatedBy;

    public function getUpdatedBy(): string
    {
        return $this->updatedBy;
    }

    public function setUpdatedBy(string $updatedBy): static
    {
        $this->updatedBy = $updatedBy;

        return $this;
    }
}
