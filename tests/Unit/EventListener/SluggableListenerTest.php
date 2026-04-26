<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\SluggableListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Seo\FixtureSluggable;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;

final class SluggableListenerTest extends TestCase
{
    public function testGeneratesSlugFromName(): void
    {
        $listener = new SluggableListener($this->config('name'));
        $entity = new FixtureSluggable;
        $entity->setName('Hello World!');

        $listener->prePersist($this->args($entity));

        self::assertSame('hello-world', $entity->getSlug());
    }

    public function testKeepsExistingSlug(): void
    {
        $listener = new SluggableListener($this->config('name'));
        $entity = new FixtureSluggable;
        $entity->setName('Hello World');
        $entity->setSlug('custom-slug');

        $listener->prePersist($this->args($entity));

        self::assertSame('custom-slug', $entity->getSlug());
    }

    public function testEmptyNameDoesNotProduceSlug(): void
    {
        $listener = new SluggableListener($this->config('name'));
        $entity = new FixtureSluggable;
        $entity->setName('');

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getSlug());
    }

    public function testIgnoresUnmarkedEntity(): void
    {
        $listener = new SluggableListener($this->config('name'));
        $listener->prePersist($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    private function config(string $fallback): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', $fallback, 500, 0, true);
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
