<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Attribute;

use Attribute;

/**
 * Marks an entity using ParentTrait/TreePathTrait so that the TreePathListener
 * rebuilds the materialized path and depth on every save.
 *
 * @example
 *   #[Tree(separator: '/', pathProperty: 'path', depthProperty: 'depth', identifier: 'id')]
 *   class Category { use ParentTrait; use TreePathTrait; ... }
 */
#[Attribute(Attribute::TARGET_CLASS)]
final class Tree
{
    public function __construct(
        public string $separator = '/',
        public string $pathProperty = 'path',
        public string $depthProperty = 'depth',
        public string $identifier = 'id',
        public string $parentProperty = 'parent',
        public int $maxDepth = 64,
    ) {}
}
