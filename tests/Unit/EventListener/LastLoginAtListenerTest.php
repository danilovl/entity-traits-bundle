<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Unit\EventListener;

use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Danilovl\EntityTraitsBundle\EventListener\LastLoginAtListener;
use DateTimeImmutable;
use Doctrine\Persistence\{
    ManagerRegistry,
    ObjectManager
};
use Danilovl\EntityTraitsBundle\Tests\Fixtures\Security\{
    FixtureLastLogin,
    FixtureUser
};
use Symfony\Component\Security\Http\Authenticator\Passport\{
    Passport,
    SelfValidatingPassport
};
use PHPUnit\Framework\TestCase;
use Symfony\Component\Clock\MockClock;
use Symfony\Component\HttpFoundation\{
    Request,
    Response
};
use Symfony\Component\Security\Core\Authentication\Token\TokenInterface;
use Symfony\Component\Security\Core\Exception\AuthenticationException;
use Symfony\Component\Security\Core\User\UserInterface;
use Symfony\Component\Security\Http\Authenticator\AuthenticatorInterface;
use Symfony\Component\Security\Http\Authenticator\Passport\Badge\UserBadge;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;
use LogicException;

final class LastLoginAtListenerTest extends TestCase
{
    public function testUpdatesLastLoginForAwareUser(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 12:00:00'));
        $user = new FixtureLastLogin;
        $om = $this->createMock(ObjectManager::class);
        $om->expects(self::once())->method('flush');
        $registry = $this->createStub(ManagerRegistry::class);
        $registry->method('getManagerForClass')->willReturn($om);

        $listener = new LastLoginAtListener($this->config(), $registry, $clock);
        $listener->onLoginSuccess($this->event($user));

        self::assertEquals(new DateTimeImmutable('2026-04-25 12:00:00'), $user->getLastLoginAt());
    }

    public function testIgnoresNonAwareUser(): void
    {
        $registry = $this->createMock(ManagerRegistry::class);
        $registry->expects(self::never())->method('getManagerForClass');

        $listener = new LastLoginAtListener($this->config(), $registry, new MockClock);
        $listener->onLoginSuccess($this->event(new FixtureUser));
    }

    public function testNoRegistryDoesNotFail(): void
    {
        $clock = new MockClock(new DateTimeImmutable('2026-04-25 12:00:00'));
        $user = new FixtureLastLogin;

        $listener = new LastLoginAtListener($this->config(), null, $clock);
        $listener->onLoginSuccess($this->event($user));

        self::assertEquals(new DateTimeImmutable('2026-04-25 12:00:00'), $user->getLastLoginAt());
    }

    private function event(object $user): LoginSuccessEvent
    {
        $userBadge = new UserBadge('user', static fn () => $user);
        $passport = new SelfValidatingPassport($userBadge);
        $authenticator = new class() implements AuthenticatorInterface {
            public function supports(Request $request): ?bool
            {
                return true;
            }

            public function authenticate(Request $request): Passport
            {
                throw new LogicException;
            }

            public function createToken(Passport $passport, string $firewallName): TokenInterface
            {
                throw new LogicException;
            }

            public function onAuthenticationSuccess(
                Request $request,
                TokenInterface $token,
                string $firewallName
            ): ?Response {
                return null;
            }

            public function onAuthenticationFailure(Request $request, AuthenticationException $exception): ?Response
            {
                return null;
            }
        };

        $token = $this->createStub(TokenInterface::class);
        $token->method('getUser')->willReturn($user instanceof UserInterface ? $user : null);

        return new LoginSuccessEvent($authenticator, $passport, $token, Request::create('/'), null, 'main');
    }

    private function config(): EntityTraitsConfig
    {
        return new EntityTraitsConfig('', 'name', 500, 0, true);
    }
}
