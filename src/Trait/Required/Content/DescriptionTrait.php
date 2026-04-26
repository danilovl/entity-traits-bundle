<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Content;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait DescriptionTrait
{
    #[ORM\Column(type: Types::TEXT, nullable: false)]
    protected string $description;

    public function getDescription(): string
    {
        return $this->description;
    }

    public function setDescription(string $description): static
    {
        $this->description = $description;

        return $this;
    }
}
