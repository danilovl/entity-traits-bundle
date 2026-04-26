<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\People;

use Doctrine\ORM\Mapping as ORM;

trait AvatarTrait
{
    #[ORM\Column(length: 255, nullable: true)]
    protected ?string $avatar = null;

    public function getAvatar(): ?string
    {
        return $this->avatar;
    }

    public function setAvatar(?string $avatar): static
    {
        $this->avatar = $avatar;

        return $this;
    }
}
