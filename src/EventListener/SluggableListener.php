<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Attribute\AutoSlug;
use Danilovl\EntityTraitsBundle\Contract\Optional\Seo\SlugAwareInterface as SlugAwareOptional;
use Danilovl\EntityTraitsBundle\Contract\Required\Seo\SlugAwareInterface as SlugAwareRequired;
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\{
    ManagerRegistry,
    ObjectManager
};
use Error;
use ReflectionObject;
use ReflectionProperty;
use Symfony\Component\String\Slugger\{
    AsciiSlugger,
    SluggerInterface
};

final readonly class SluggableListener
{
    private SluggerInterface $slugger;

    private string $fallbackField;

    public function __construct(
        EntityTraitsConfig $config,
        private ?ManagerRegistry $registry = null,
        ?SluggerInterface $slugger = null,
    ) {
        $this->fallbackField = $config->sluggableFallbackField;
        $this->slugger = $slugger ?? new AsciiSlugger;
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $this->ensureSlug($args->getObject());
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function preUpdate(LifecycleEventArgs $args): void
    {
        $this->ensureSlug($args->getObject());
    }

    private function ensureSlug(object $entity): void
    {
        if (!$entity instanceof SlugAwareOptional && !$entity instanceof SlugAwareRequired) {
            return;
        }

        $autoSlug = $this->resolveAutoSlug($entity) ?? new AutoSlug(from: $this->fallbackField);
        $sourceField = $autoSlug->from;
        $unique = $autoSlug->unique;
        $regenerateOnChange = $autoSlug->regenerateOnChange;

        $current = $this->readCurrentSlug($entity);

        $sourceValue = $this->readField($entity, $sourceField);
        if ($sourceValue === null || $sourceValue === '') {
            return;
        }

        $candidate = $this->slugger->slug($sourceValue)->lower()->toString();

        if ($current !== null && $current !== '') {
            if (!$regenerateOnChange) {
                return;
            }

            $expectedFromCurrent = $this->stripUniqueSuffix($current);
            if ($expectedFromCurrent === $candidate) {
                return;
            }
        }

        if ($unique) {
            $candidate = $this->makeUnique($entity, $candidate);
        }

        $entity->setSlug($candidate);
    }

    private function readCurrentSlug(SlugAwareOptional|SlugAwareRequired $entity): ?string
    {
        try {
            return $entity->getSlug();
        } catch (Error) {
            return null;
        }
    }

    private function resolveAutoSlug(object $entity): ?AutoSlug
    {
        $reflection = new ReflectionObject($entity);
        $attributes = $reflection->getAttributes(AutoSlug::class);

        foreach ($attributes as $attribute) {
            /** @var AutoSlug $instance */
            $instance = $attribute->newInstance();

            return $instance;
        }

        return null;
    }

    private function readField(object $entity, string $field): ?string
    {
        if (!property_exists($entity, $field)) {
            return null;
        }

        $reflection = new ReflectionProperty($entity, $field);
        $isInitialized = $reflection->isInitialized($entity);
        if (!$isInitialized) {
            return null;
        }

        $value = $reflection->getValue($entity);

        return is_string($value) ? $value : null;
    }

    private function makeUnique(object $entity, string $base): string
    {
        $manager = $this->registry?->getManagerForClass($entity::class);
        if (!$manager instanceof EntityManagerInterface) {
            return $base;
        }

        $candidate = $base;
        $suffix = 2;
        $maxAttempts = 100;

        while ($maxAttempts-- > 0) {
            $slugTaken = $this->slugTaken($manager, $entity, $candidate);
            if (!$slugTaken) {
                return $candidate;
            }

            $candidate = $base . '-' . $suffix;
            $suffix++;
        }

        return $candidate;
    }

    private function slugTaken(EntityManagerInterface $manager, object $entity, string $candidate): bool
    {
        $classMetadata = $manager->getClassMetadata($entity::class);
        $rootClass = $classMetadata->rootEntityName;

        $qb = $manager->createQueryBuilder()
            ->select('COUNT(e)')
            ->from($rootClass, 'e')
            ->where('e.slug = :slug')
            ->setParameter('slug', $candidate);

        $identifierFields = $classMetadata->getIdentifierFieldNames();
        $identifierValues = $classMetadata->getIdentifierValues($entity);

        foreach ($identifierFields as $field) {
            if (!isset($identifierValues[$field])) {
                continue;
            }

            $parameter = 'id_' . $field;
            $condition = sprintf('e.%s != :%s', $field, $parameter);
            $qb->andWhere($condition);
            $qb->setParameter($parameter, $identifierValues[$field]);
        }

        return (int) $qb->getQuery()->getSingleScalarResult() > 0;
    }

    private function stripUniqueSuffix(string $slug): string
    {
        return (string) preg_replace('~-\d+$~', '', $slug);
    }
}
