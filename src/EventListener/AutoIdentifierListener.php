<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\EventListener;

use Danilovl\EntityTraitsBundle\Attribute\{
    AutoIdentifier,
    AutoToken,
    AutoUlid,
    AutoUuid
};
use Danilovl\EntityTraitsBundle\DependencyInjection\Config\EntityTraitsConfig;
use Doctrine\Persistence\Event\LifecycleEventArgs;
use Doctrine\Persistence\ObjectManager;
use LogicException;
use ReflectionAttribute;
use ReflectionObject;
use Symfony\Component\Uid\{
    Ulid,
    Uuid
};

/**
 * Generates identifier values on prePersist for properties marked with
 * #[AutoToken], #[AutoUuid], #[AutoUlid], or #[AutoIdentifier].
 *
 * #[AutoIdentifier] defers to danilovl_entity_traits.identity.default_strategy
 * (uuid | ulid). Class-level attributes are also supported and target the
 * property named in the attribute's `property` field.
 */
final class AutoIdentifierListener
{
    private string $defaultStrategy;

    public function __construct(EntityTraitsConfig $config)
    {
        $this->defaultStrategy = $config->identityDefaultStrategy;
    }

    /**
     * @param LifecycleEventArgs<ObjectManager> $args
     */
    public function prePersist(LifecycleEventArgs $args): void
    {
        $entity = $args->getObject();
        $reflection = new ReflectionObject($entity);

        $jobs = $this->collectJobs($entity, $reflection);

        foreach ($jobs as $propertyName => $value) {
            $this->fillIfEmpty($entity, $reflection, $propertyName, $value);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function collectJobs(object $entity, ReflectionObject $reflection): array
    {
        $jobs = [];
        $attributes = $reflection->getAttributes(AutoToken::class);

        foreach ($attributes as $attribute) {
            /** @var AutoToken $token */
            $token = $attribute->newInstance();
            $this->assertPropertyExists($entity, $token->property, AutoToken::class);
            $jobProperty = $token->property;
            $jobs[$jobProperty] = $this->generateToken($token->length);
        }
        $attributes = $reflection->getAttributes(AutoUuid::class);

        foreach ($attributes as $attribute) {
            /** @var AutoUuid $uuid */
            $uuid = $attribute->newInstance();
            $this->assertPropertyExists($entity, $uuid->property, AutoUuid::class);
            $jobProperty = $uuid->property;
            $jobs[$jobProperty] = Uuid::v7();
        }
        $attributes = $reflection->getAttributes(AutoUlid::class);

        foreach ($attributes as $attribute) {
            /** @var AutoUlid $ulid */
            $ulid = $attribute->newInstance();
            $this->assertPropertyExists($entity, $ulid->property, AutoUlid::class);
            $jobProperty = $ulid->property;
            $jobs[$jobProperty] = new Ulid;
        }
        $attributes = $reflection->getAttributes(AutoIdentifier::class);

        foreach ($attributes as $attribute) {
            /** @var AutoIdentifier $autoId */
            $autoId = $attribute->newInstance();
            $this->assertPropertyExists($entity, $autoId->property, AutoIdentifier::class);
            $value = $this->generateByDefaultStrategy();
            if ($value !== null) {
                $jobProperty = $autoId->property;
                $jobs[$jobProperty] = $value;
            }
        }

        foreach ($reflection->getProperties() as $property) {
            $propertyName = $property->getName();

            foreach ($property->getAttributes() as $attribute) {
                $value = $this->resolvePropertyAttributeValue($attribute);
                if ($value === null) {
                    continue;
                }

                $jobs[$propertyName] = $value;
            }
        }

        return $jobs;
    }

    /**
     * @param ReflectionAttribute<object> $attribute
     */
    private function resolvePropertyAttributeValue(ReflectionAttribute $attribute): mixed
    {
        $name = $attribute->getName();

        if ($name === AutoToken::class) {
            /** @var AutoToken $token */
            $token = $attribute->newInstance();

            return $this->generateToken($token->length);
        }

        if ($name === AutoUuid::class) {
            return Uuid::v7();
        }

        if ($name === AutoUlid::class) {
            return new Ulid;
        }

        if ($name === AutoIdentifier::class) {
            return $this->generateByDefaultStrategy();
        }

        return null;
    }

    private function generateByDefaultStrategy(): Uuid|Ulid|null
    {
        return match ($this->defaultStrategy) {
            'uuid' => Uuid::v7(),
            'ulid' => new Ulid,
            default => null,
        };
    }

    private function generateToken(int $length): string
    {
        $bytesLength = max(1, (int) ceil($length / 2));
        $bytes = random_bytes($bytesLength);

        return bin2hex($bytes);
    }

    private function assertPropertyExists(object $entity, string $property, string $attributeClass): void
    {
        if (property_exists($entity, $property)) {
            return;
        }

        $message = sprintf(
            'Class-level attribute %s on %s references property "%s" which does not exist.',
            $attributeClass,
            $entity::class,
            $property
        );

        throw new LogicException($message);
    }

    private function fillIfEmpty(object $entity, ReflectionObject $reflection, string $property, mixed $value): void
    {
        $hasProperty = $reflection->hasProperty($property);
        if (!$hasProperty) {
            return;
        }

        $reflectionProperty = $reflection->getProperty($property);
        $isInitialized = $reflectionProperty->isInitialized($entity);
        if (!$isInitialized) {
            $reflectionProperty->setValue($entity, $value);

            return;
        }

        $currentValue = $reflectionProperty->getValue($entity);
        if ($currentValue === null || $currentValue === '') {
            $reflectionProperty->setValue($entity, $value);
        }
    }
}
