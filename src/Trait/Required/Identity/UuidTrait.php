<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Identity;

use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Uid\Uuid;

trait UuidTrait
{
    #[ORM\Id]
    #[ORM\Column(type: 'uuid', nullable: false, unique: true)]
    protected Uuid $id;

    public function __construct()
    {
        if (!isset($this->id)) {
            $this->id = Uuid::v7();
        }
    }

    public function getId(): Uuid
    {
        return $this->id;
    }

    public function isNew(): bool
    {
        return !isset($this->id);
    }
}
