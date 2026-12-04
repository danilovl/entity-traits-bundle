<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\LastLoginAtAwareInterface as LastLoginAtAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\LastLoginAtAwareInterface as LastLoginAtAwareRequired;
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use DateTimeImmutable;
use Doctrine\Persistence\ManagerRegistry;
use Error;
use Psr\Clock\ClockInterface;
use Symfony\Component\Clock\Clock;
use Symfony\Component\Security\Http\Event\LoginSuccessEvent;

/**
 * Updates LastLoginAt on the authenticated user when a login succeeds.
 *
 * When configured with a non-zero throttle, repeated logins within that window
 * are skipped to avoid hot writes on high-traffic re-auth flows.
 */
final readonly class LastLoginAtListener
{
    private ClockInterface $clock;

    private int $throttleSeconds;

    public function __construct(
        EntityTraitsConfig $config,
        private ?ManagerRegistry $registry = null,
        ?ClockInterface $clock = null,
    ) {
        $this->clock = $clock ?? new Clock;
        $this->throttleSeconds = $config->lastLoginAtThrottleSeconds;
    }

    public function onLoginSuccess(LoginSuccessEvent $event): void
    {
        $user = $event->getUser();

        if (!$user instanceof LastLoginAtAwareOptional && !$user instanceof LastLoginAtAwareRequired) {
            return;
        }

        $now = DateTimeImmutable::createFromInterface($this->clock->now());
        $isThrottled = $this->throttleSeconds > 0 && $this->isWithinThrottle($user, $now);

        if ($isThrottled) {
            return;
        }

        $user->setLastLoginAt($now);

        $manager = $this->registry?->getManagerForClass($user::class);
        $manager?->flush();
    }

    private function isWithinThrottle(
        LastLoginAtAwareOptional|LastLoginAtAwareRequired $user,
        DateTimeImmutable $now
    ): bool {
        try {
            $previous = $user->getLastLoginAt();
        } catch (Error) {
            return false;
        }

        if ($previous === null) {
            return false;
        }

        return $now->getTimestamp() - $previous->getTimestamp() < $this->throttleSeconds;
    }
}
