<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Sorting;

use Danilovl\EntityTraitsBundle\Attribute\Tree;
use Danilovl\EntityTraitsBundle\Trait\Optional\Sorting\{
    ParentTrait,
    TreePathTrait
};

#[Tree]
final class FixtureTreeNode
{
    use ParentTrait;
    use TreePathTrait;

    public ?int $id = null;

    public function setId(?int $id): static
    {
        $this->id = $id;

        return $this;
    }
}
