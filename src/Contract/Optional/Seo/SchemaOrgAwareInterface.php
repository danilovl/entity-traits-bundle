<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Optional\Seo;

interface SchemaOrgAwareInterface
{
    /**
     * @return array<string, mixed>|null
     */
    public function getSchemaOrg(): ?array;

    /**
     * @param array<string, mixed>|null $schemaOrg
     */
    public function setSchemaOrg(?array $schemaOrg): static;
}
