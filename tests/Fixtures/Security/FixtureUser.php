<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Tests\Fixtures\Security;

use Symfony\Component\Security\Core\User\UserInterface;

final class FixtureUser implements UserInterface
{
    /** @param non-empty-string $username */
    public function __construct(public string $username = 'alice') {}

    public function getRoles(): array
    {
        return ['ROLE_USER'];
    }

    public function eraseCredentials(): void {}

    /** @return non-empty-string */
    public function getUserIdentifier(): string
    {
        return $this->username;
    }
}
