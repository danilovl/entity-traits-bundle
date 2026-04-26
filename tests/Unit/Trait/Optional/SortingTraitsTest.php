<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\Trait\Optional;

use Danilovl\EntityTraitsBundle\Tests\Fixtures\Sorting\FixtureTreeNode;
use Danilovl\EntityTraitsBundle\Trait\Optional\Sorting\{
    LevelTrait,
    PositionTrait,
    PriorityTrait,
    TreePathTrait
};
use PHPUnit\Framework\TestCase;

final class SortingTraitsTest extends TestCase
{
    public function testLevel(): void
    {
        $entity = new class() {
            use LevelTrait;
        };
        $entity->setLevel(2);
        self::assertSame(2, $entity->getLevel());
    }

    public function testPosition(): void
    {
        $entity = new class() {
            use PositionTrait;
        };
        $entity->setPosition(10);
        self::assertSame(10, $entity->getPosition());
    }

    public function testPriority(): void
    {
        $entity = new class() {
            use PriorityTrait;
        };
        $entity->setPriority(5);
        self::assertSame(5, $entity->getPriority());
    }

    public function testTreePath(): void
    {
        $entity = new class() {
            use TreePathTrait;
        };
        $entity->setPath('/1/2/3');
        $entity->setDepth(2);
        self::assertSame('/1/2/3', $entity->getPath());
        self::assertSame(2, $entity->getDepth());
    }

    public function testParentRootHasChildren(): void
    {
        $root = new FixtureTreeNode;
        $root->initializeParentTrait();
        self::assertTrue($root->isRoot());
        self::assertFalse($root->hasChildren());

        $child = new FixtureTreeNode;
        $root->addChild($child);

        self::assertTrue($root->hasChildren());
        self::assertSame($root, $child->getParent());
        self::assertFalse($child->isRoot());
    }

    public function testParentAddDoesNotDuplicate(): void
    {
        $root = new FixtureTreeNode;
        $root->initializeParentTrait();
        $child = new FixtureTreeNode;
        $root->addChild($child);
        $root->addChild($child);

        self::assertCount(1, $root->getChildren());
    }

    public function testParentRemoveChildClearsLink(): void
    {
        $root = new FixtureTreeNode;
        $root->initializeParentTrait();
        $child = new FixtureTreeNode;
        $root->addChild($child);

        $root->removeChild($child);

        self::assertCount(0, $root->getChildren());
        self::assertNull($child->getParent());
    }
}
