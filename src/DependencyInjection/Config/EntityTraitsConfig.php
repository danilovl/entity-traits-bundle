<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\DependencyInjection\Config;

final readonly class EntityTraitsConfig
{
    public function __construct(
        public string $blameableUserClass,
        public string $sluggableFallbackField,
        public int $userAgentMaxLength,
        public int $lastLoginAtThrottleSeconds,
        public bool $tagsNormalizationLowercase,
        public bool $blameableUseUsernameString = false,
        public string $identityDefaultStrategy = 'int',
        public string $timestampableTimezone = 'UTC',
    ) {}
}
