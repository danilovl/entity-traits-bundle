<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\{
    CreatedAtAwareInterface as CreatedAtAwareOptional,
    UpdatedAtAwareInterface as UpdatedAtAwareOptional
};
use Danilovl\EntityTraitsBundle\Contract\Required\Timestampable\{
    CreatedAtAwareInterface as CreatedAtAwareRequired,
    UpdatedAtAwareInterface as UpdatedAtAwareRequired
};
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use DateTimeImmutable;
use DateTimeZone;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use Error;
use Psr\Clock\ClockInterface;
use Symfony\Component\Clock\Clock;

final readonly class TimestampableListener
{
    private ClockInterface $clock;

    private DateTimeZone $timezone;

    public function __construct(EntityTraitsConfig $config, ?ClockInterface $clock = null)
    {
        $this->clock = $clock ?? new Clock;
        $this->timezone = new DateTimeZone($config->timestampableTimezone);
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();
        $now = DateTimeImmutable::createFromInterface($this->clock->now())
            ->setTimezone($this->timezone);

        if ($entity instanceof CreatedAtAwareOptional || $entity instanceof CreatedAtAwareRequired) {
            try {
                $existing = $entity->getCreatedAt();
                if ($existing === null) {
                    $entity->setCreatedAt($now);
                }
            } catch (Error) {
                $entity->setCreatedAt($now);
            }
        }

        if ($entity instanceof UpdatedAtAwareOptional || $entity instanceof UpdatedAtAwareRequired) {
            $entity->setUpdatedAt($now);
        }
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function preUpdate(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();

        if ($entity instanceof UpdatedAtAwareOptional || $entity instanceof UpdatedAtAwareRequired) {
            $now = DateTimeImmutable::createFromInterface($this->clock->now())->setTimezone($this->timezone);
            $entity->setUpdatedAt($now);
        }
    }
}
