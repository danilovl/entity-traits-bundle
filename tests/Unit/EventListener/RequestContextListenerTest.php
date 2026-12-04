<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\RequestContextListener;
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Audit\FixtureRequestContext;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use PHPUnit\Framework\TestCase;
use Symfony\Component\HttpFoundation\{
    Request,
    RequestStack
};

final class RequestContextListenerTest extends TestCase
{
    public function testFillsIpAndUserAgentFromRequest(): void
    {
        $request = Request::create('/');
        $request->server->set('REMOTE_ADDR', '203.0.113.5');
        $request->headers->set('User-Agent', 'Mozilla/5.0 Test');

        $stack = new RequestStack;
        $stack->push($request);

        $listener = new RequestContextListener($this->config(), $stack);
        $entity = new FixtureRequestContext;

        $listener->prePersist($this->args($entity));

        self::assertSame('203.0.113.5', $entity->getIpAddress());
        self::assertSame('Mozilla/5.0 Test', $entity->getUserAgent());
    }

    public function testNoRequestStackSkips(): void
    {
        $listener = new RequestContextListener($this->config(), null);
        $entity = new FixtureRequestContext;

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getIpAddress());
        self::assertNull($entity->getUserAgent());
    }

    public function testNoCurrentRequestSkips(): void
    {
        $listener = new RequestContextListener($this->config(), new RequestStack);
        $entity = new FixtureRequestContext;

        $listener->prePersist($this->args($entity));

        self::assertNull($entity->getIpAddress());
    }

    public function testKeepsExistingValues(): void
    {
        $request = Request::create('/');
        $request->server->set('REMOTE_ADDR', '203.0.113.5');
        $stack = new RequestStack;
        $stack->push($request);

        $listener = new RequestContextListener($this->config(), $stack);
        $entity = new FixtureRequestContext;
        $entity->setIpAddress('10.0.0.1');

        $listener->prePersist($this->args($entity));

        self::assertSame('10.0.0.1', $entity->getIpAddress());
    }

    public function testTrimsLongUserAgent(): void
    {
        $request = Request::create('/');
        $request->headers->set('User-Agent', str_repeat('a', 1_000));
        $stack = new RequestStack;
        $stack->push($request);

        $listener = new RequestContextListener($this->config(), $stack);
        $entity = new FixtureRequestContext;

        $listener->prePersist($this->args($entity));

        self::assertSame(500, mb_strlen((string) $entity->getUserAgent()));
    }

    private function config(): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true);
    }

    /** @return LifecycleEventArgs<ObjectManager> */
    private function args(object $entity): LifecycleEventArgs
    {
        $om = $this->createStub(ObjectManager::class);

        return new LifecycleEventArgs($entity, $om);
    }
}
