<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Identity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Ulid;

trait UlidTrait
{
    #[ORM\Id]
    #[ORM\Column(type: 'ulid', nullable: false, unique: true)]
    protected Ulid $id;

    public function __construct()
    {
        if (!isset($this->id)) {
            $this->id = new Ulid;
        }
    }

    public function getId(): Ulid
    {
        return $this->id;
    }

    public function isNew(): bool
    {
        return !isset($this->id);
    }
}
