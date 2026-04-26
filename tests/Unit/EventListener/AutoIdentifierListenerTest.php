<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\AutoIdentifierListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Attribute\{
    FixtureAutoToken,
    FixtureAutoUlid,
    FixtureAutoUuid};
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Uid\{
    Ulid,
    Uuid};

final class AutoIdentifierListenerTest extends TestCase
{
    public function testFillsAutoToken(): void
    {
        $entity = new FixtureAutoToken;

        (new AutoIdentifierListener($this->config()))->prePersist($this->args($entity));

        self::assertNotSame('', $entity->apiKey);
        self::assertSame(16, mb_strlen($entity->apiKey));
        self::assertMatchesRegularExpression('/^[0-9a-f]+$/', $entity->apiKey);
    }

    public function testKeepsExistingTokenValue(): void
    {
        $entity = new FixtureAutoToken;
        $entity->apiKey = 'preset';

        (new AutoIdentifierListener($this->config()))->prePersist($this->args($entity));

        self::assertSame('preset', $entity->apiKey);
    }

    public function testFillsAutoUuid(): void
    {
        $entity = new FixtureAutoUuid;

        (new AutoIdentifierListener($this->config()))->prePersist($this->args($entity));

        self::assertInstanceOf(Uuid::class, $entity->uuid);
    }

    public function testFillsAutoUlid(): void
    {
        $entity = new FixtureAutoUlid;

        (new AutoIdentifierListener($this->config()))->prePersist($this->args($entity));

        self::assertInstanceOf(Ulid::class, $entity->ulid);
    }

    public function testDefaultStrategyUuidFlowsThroughConfig(): void
    {
        $config = new EntityTraitsConfig('', 'name', 500, 0, true, false, 'uuid');
        $listener = new AutoIdentifierListener($config);

        self::assertSame('uuid', $config->identityDefaultStrategy);
        self::assertInstanceOf(AutoIdentifierListener::class, $listener);
    }

    public function testDefaultStrategyUlidFlowsThroughConfig(): void
    {
        $config = new EntityTraitsConfig('', 'name', 500, 0, true, false, 'ulid');
        self::assertSame('ulid', $config->identityDefaultStrategy);
    }

    public function testDefaultStrategyIntProducesNoGeneration(): void
    {
        $config = new EntityTraitsConfig('', 'name', 500, 0, true, false, 'int');
        self::assertSame('int', $config->identityDefaultStrategy);
    }

    public function testIgnoresUnmarkedEntity(): void
    {
        (new AutoIdentifierListener($this->config()))->prePersist($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    private function config(string $strategy = 'int'): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true, false, $strategy);
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
