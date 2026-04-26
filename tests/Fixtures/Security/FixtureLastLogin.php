<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Security;

use Danilovl\EntityTraitsBundle\Contract\Optional\Timestampable\LastLoginAtAwareInterface;
use Danilovl\EntityTraitsBundle\Trait\Optional\Timestampable\LastLoginAtTrait;
use Symfony\Component\Security\Core\User\UserInterface;

final class FixtureLastLogin implements LastLoginAtAwareInterface, UserInterface
{
    use LastLoginAtTrait;

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void {}

    public function getUserIdentifier(): string
    {
        return 'user';
    }
}
