<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Contact;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait EmailConfirmableTrait
{
    #[ORM\Column(type: Types::STRING, length: 180, nullable: true)]
    protected ?string $email = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $emailConfirmedAt = null;

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(?string $email): static
    {
        $this->email = $email;

        return $this;
    }

    public function getEmailConfirmedAt(): ?DateTimeImmutable
    {
        return $this->emailConfirmedAt;
    }

    public function setEmailConfirmedAt(?DateTimeImmutable $emailConfirmedAt): static
    {
        $this->emailConfirmedAt = $emailConfirmedAt;

        return $this;
    }

    public function isEmailConfirmed(): bool
    {
        return $this->emailConfirmedAt !== null;
    }

    public function confirmEmail(): static
    {
        $this->emailConfirmedAt = new DateTimeImmutable;

        return $this;
    }
}
