<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\TagsNormalizationListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Misc\FixtureTaggable;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;

final class TagsNormalizationListenerTest extends TestCase
{
    public function testNormalizesTagsOnPrePersist(): void
    {
        $entity = new FixtureTaggable;
        $entity->setTags(['  PHP  ', 'PHP', 'symfony', '', 'Symfony']);

        (new TagsNormalizationListener($this->config()))->prePersist($this->args($entity));

        self::assertSame(['php', 'symfony'], $entity->getTags());
    }

    public function testNormalizesOnPreUpdate(): void
    {
        $entity = new FixtureTaggable;
        $entity->setTags(['Foo', 'BAR']);

        (new TagsNormalizationListener($this->config()))->preUpdate($this->args($entity));

        self::assertSame(['foo', 'bar'], $entity->getTags());
    }

    public function testHandlesNullTags(): void
    {
        $entity = new FixtureTaggable;

        (new TagsNormalizationListener($this->config()))->prePersist($this->args($entity));

        self::assertNull($entity->getTags());
    }

    public function testIgnoresUnmarkedEntity(): void
    {
        (new TagsNormalizationListener($this->config()))->prePersist($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }

    private function config(): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true);
    }
}
