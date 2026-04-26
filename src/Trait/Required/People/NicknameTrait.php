<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\People;

use Doctrine\ORM\Mapping as ORM;

trait NicknameTrait
{
    #[ORM\Column(length: 80, nullable: false)]
    protected string $nickname;

    public function getNickname(): string
    {
        return $this->nickname;
    }

    public function setNickname(string $nickname): static
    {
        $this->nickname = $nickname;

        return $this;
    }
}
