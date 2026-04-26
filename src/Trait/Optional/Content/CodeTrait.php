<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Content;

use Doctrine\ORM\Mapping as ORM;

trait CodeTrait
{
    #[ORM\Column(length: 100, unique: true, nullable: true)]
    protected ?string $code = null;

    public function getCode(): ?string
    {
        return $this->code;
    }

    public function setCode(?string $code): static
    {
        $this->code = $code;

        return $this;
    }
}
