<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Seo;

use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait SchemaOrgTrait
{
    /**
     * @var array<string, mixed>
     */
    #[ORM\Column(type: Types::JSON, nullable: false)]
    protected array $schemaOrg = [];

    /**
     * @return array<string, mixed>
     */
    public function getSchemaOrg(): array
    {
        return $this->schemaOrg;
    }

    /**
     * @param array<string, mixed> $schemaOrg
     */
    public function setSchemaOrg(array $schemaOrg): static
    {
        $this->schemaOrg = $schemaOrg;

        return $this;
    }
}
