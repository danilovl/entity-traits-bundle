<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Identity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

trait UuidTrait
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', nullable: false, unique: true)]
    protected ?Uuid $id = null;

    public function __construct()
    {
        if ($this->id === null) {
            $this->id = Uuid::v7();
        }
    }

    public function getId(): ?Uuid
    {
        return $this->id;
    }

    public function isNew(): bool
    {
        return $this->id === null;
    }
}
