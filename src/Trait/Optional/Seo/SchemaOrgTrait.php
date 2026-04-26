<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Seo;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait SchemaOrgTrait
{
    /**
     * @var array<string, mixed>|null
     */
    #[ORM\Column(type: Types::JSON, nullable: true)]
    protected ?array $schemaOrg = null;

    /**
     * @return array<string, mixed>|null
     */
    public function getSchemaOrg(): ?array
    {
        return $this->schemaOrg;
    }

    /**
     * @param array<string, mixed>|null $schemaOrg
     */
    public function setSchemaOrg(?array $schemaOrg): static
    {
        $this->schemaOrg = $schemaOrg;

        return $this;
    }
}
