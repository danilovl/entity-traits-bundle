<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Identity;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait IdTrait
{
    #[ORM\Id]
    #[ORM\GeneratedValue(strategy: 'AUTO')]
    #[ORM\Column(type: Types::INTEGER, nullable: false, options: ['unsigned' => true])]
    protected ?int $id = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isNew(): bool
    {
        return $this->id === null;
    }
}
