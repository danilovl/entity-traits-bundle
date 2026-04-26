<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Identity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Ulid;

trait UlidTrait
{
    #[ORM\Id]
    #[ORM\Column(type: 'ulid', nullable: false, unique: true)]
    protected ?Ulid $id = null;

    public function __construct()
    {
        if ($this->id === null) {
            $this->id = new Ulid;
        }
    }

    public function getId(): ?Ulid
    {
        return $this->id;
    }

    public function isNew(): bool
    {
        return $this->id === null;
    }
}
