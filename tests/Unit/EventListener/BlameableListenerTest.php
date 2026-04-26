<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\BlameableListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Audit\{FixtureBlameable, FixtureBlameableString};
use Danilovl\EntityTraitsBundle\Tests\Fixtures\FixturePlain;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Security\FixtureUser;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Bundle\SecurityBundle\Security;

final class BlameableListenerTest extends TestCase
{
    public function testPrePersistFillsBoth(): void
    {
        $user = new FixtureUser;
        $listener = new BlameableListener($this->config(), $this->security($user));
        $entity = new FixtureBlameable;

        $listener->prePersist($this->args($entity));

        self::assertSame($user, $entity->getCreatedBy());
        self::assertSame($user, $entity->getUpdatedBy());
    }

    public function testPrePersistDoesNotOverrideExisting(): void
    {
        $previous = new FixtureUser('bob');
        $current = new FixtureUser('alice');
        $listener = new BlameableListener($this->config(), $this->security($current));
        $entity = new FixtureBlameable;
        $entity->setCreatedBy($previous);
        $entity->setUpdatedBy($previous);

        $listener->prePersist($this->args($entity));

        self::assertSame($previous, $entity->getCreatedBy());
        self::assertSame($previous, $entity->getUpdatedBy());
    }

    public function testPreUpdateOverridesUpdatedByOnly(): void
    {
        $previous = new FixtureUser('bob');
        $current = new FixtureUser('alice');
        $listener = new BlameableListener($this->config(), $this->security($current));
        $entity = new FixtureBlameable;
        $entity->setCreatedBy($previous);
        $entity->setUpdatedBy($previous);

        $listener->preUpdate($this->args($entity));

        self::assertSame($previous, $entity->getCreatedBy());
        self::assertSame($current, $entity->getUpdatedBy());
    }

    public function testNoSecurityServiceDoesNothing(): void
    {
        $listener = new BlameableListener($this->config(), null);
        $entity = new FixtureBlameable;

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getCreatedBy());
        self::assertNull($entity->getUpdatedBy());
    }

    public function testNoUserDoesNothing(): void
    {
        $listener = new BlameableListener($this->config(), $this->security(null));
        $entity = new FixtureBlameable;

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getCreatedBy());
    }

    public function testUserClassMismatchSkips(): void
    {
        $user = new FixtureUser;
        $config = new EntityTraitsConfig(
            blameableUserClass: 'App\\NonExistent\\Class',
            sluggableFallbackField: 'name',
            userAgentMaxLength: 500,
            lastLoginAtThrottleSeconds: 0,
            tagsNormalizationLowercase: true,
        );
        $listener = new BlameableListener($config, $this->security($user));
        $entity = new FixtureBlameable;

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getCreatedBy());
    }

    public function testIgnoresUnmarkedEntity(): void
    {
        $listener = new BlameableListener($this->config(), $this->security(new FixtureUser));
        $listener->prePersist($this->args(new FixturePlain));

        $this->expectNotToPerformAssertions();
    }

    public function testUseUsernameStringFillsIdentifierOnPersist(): void
    {
        $user = new FixtureUser('alice');
        $config = new EntityTraitsConfig(
            blameableUserClass: '',
            sluggableFallbackField: 'name',
            userAgentMaxLength: 500,
            lastLoginAtThrottleSeconds: 0,
            tagsNormalizationLowercase: true,
            blameableUseUsernameString: true,
        );
        $listener = new BlameableListener($config, $this->security($user));
        $entity = new FixtureBlameableString;

        $listener->prePersist($this->args($entity));

        self::assertSame('alice', $entity->getCreatedBy());
        self::assertSame('alice', $entity->getUpdatedBy());
    }

    public function testUseUsernameStringFillsIdentifierOnUpdate(): void
    {
        $user = new FixtureUser('bob');
        $config = new EntityTraitsConfig(
            blameableUserClass: '',
            sluggableFallbackField: 'name',
            userAgentMaxLength: 500,
            lastLoginAtThrottleSeconds: 0,
            tagsNormalizationLowercase: true,
            blameableUseUsernameString: true,
        );
        $listener = new BlameableListener($config, $this->security($user));
        $entity = new FixtureBlameableString;
        $entity->setCreatedBy('alice');
        $entity->setUpdatedBy('alice');

        $listener->preUpdate($this->args($entity));

        self::assertSame('alice', $entity->getCreatedBy());
        self::assertSame('bob', $entity->getUpdatedBy());
    }

    public function testUseUsernameStringDoesNotOverrideExistingCreatedBy(): void
    {
        $user = new FixtureUser('alice');
        $config = new EntityTraitsConfig(
            blameableUserClass: '',
            sluggableFallbackField: 'name',
            userAgentMaxLength: 500,
            lastLoginAtThrottleSeconds: 0,
            tagsNormalizationLowercase: true,
            blameableUseUsernameString: true,
        );
        $listener = new BlameableListener($config, $this->security($user));
        $entity = new FixtureBlameableString;
        $entity->setCreatedBy('original');

        $listener->prePersist($this->args($entity));

        self::assertSame('original', $entity->getCreatedBy());
    }

    private function config(): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true);
    }

    private function security(?FixtureUser $user): Security
    {
        $security = $this->createStub(Security::class);
        $security->method('getUser')->willReturn($user);

        return $security;
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
