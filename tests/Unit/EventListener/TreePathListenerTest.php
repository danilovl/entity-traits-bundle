<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\EventListener\TreePathListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Sorting\FixtureTreeNode;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;

final class TreePathListenerTest extends TestCase
{
    public function testRebuildsRootPath(): void
    {
        $root = (new FixtureTreeNode)->setId(1);

        (new TreePathListener)->prePersist($this->args($root));

        self::assertSame('/1', $root->getPath());
        self::assertSame(0, $root->getDepth());
    }

    public function testRebuildsNestedPath(): void
    {
        $root = (new FixtureTreeNode)->setId(1);
        $child = (new FixtureTreeNode)->setId(2);
        $child->setParent($root);
        $grandchild = (new FixtureTreeNode)->setId(3);
        $grandchild->setParent($child);

        (new TreePathListener)->prePersist($this->args($grandchild));

        self::assertSame('/1/2/3', $grandchild->getPath());
        self::assertSame(2, $grandchild->getDepth());
    }

    public function testEntityWithoutIdYieldsNullPath(): void
    {
        $node = new FixtureTreeNode;

        (new TreePathListener)->prePersist($this->args($node));

        self::assertNull($node->getPath());
        self::assertSame(0, $node->getDepth());
    }

    public function testIgnoresEntityWithoutTreeAttribute(): void
    {
        (new TreePathListener)->prePersist($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
