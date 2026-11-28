<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Audit\{
    IpAddressAwareInterface as IpAddressAwareOptional,
    UserAgentAwareInterface as UserAgentAwareOptional
};
use Danilovl\EntityTraitsBundle\Contract\Required\Audit\{
    IpAddressAwareInterface as IpAddressAwareRequired,
    UserAgentAwareInterface as UserAgentAwareRequired
};
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use Error;
use Symfony\Component\HttpFoundation\RequestStack;

/**
 * Populates IpAddressAware / UserAgentAware fields from the current Request
 * on prePersist when they're not already set.
 */
final readonly class RequestContextListener
{
    private int $userAgentMaxLength;

    public function __construct(
        EntityTraitsConfig $config,
        private ?RequestStack $requestStack = null,
    ) {
        $this->userAgentMaxLength = $config->userAgentMaxLength;
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $request = $this->requestStack?->getCurrentRequest();
        if ($request === null) {
            return;
        }

        $entity = $args->getObject();

        if ($entity instanceof IpAddressAwareOptional || $entity instanceof IpAddressAwareRequired) {
            $hasIpAddress = $this->hasIpAddress($entity);
            if (!$hasIpAddress) {
                $ip = $request->getClientIp();
                if ($ip !== null) {
                    $entity->setIpAddress($ip);
                }
            }
        }

        if ($entity instanceof UserAgentAwareOptional || $entity instanceof UserAgentAwareRequired) {
            $hasUserAgent = $this->hasUserAgent($entity);
            if (!$hasUserAgent) {
                $userAgent = $request->headers->get('User-Agent');
                if ($userAgent !== null) {
                    $entity->setUserAgent(mb_substr($userAgent, 0, $this->userAgentMaxLength));
                }
            }
        }
    }

    private function hasIpAddress(IpAddressAwareOptional|IpAddressAwareRequired $entity): bool
    {
        try {
            $value = $entity->getIpAddress();

            return $value !== null && $value !== '';
        } catch (Error) {
            return false;
        }
    }

    private function hasUserAgent(UserAgentAwareOptional|UserAgentAwareRequired $entity): bool
    {
        try {
            $value = $entity->getUserAgent();

            return $value !== null && $value !== '';
        } catch (Error) {
            return false;
        }
    }
}
