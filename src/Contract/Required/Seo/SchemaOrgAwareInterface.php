<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Contract\Required\Seo;

interface SchemaOrgAwareInterface
{
    /**
     * @return array<string, mixed>
     */
    public function getSchemaOrg(): array;

    /**
     * @param array<string, mixed> $schemaOrg
     */
    public function setSchemaOrg(array $schemaOrg): static;
}
