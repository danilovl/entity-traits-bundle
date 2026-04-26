<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Business;

use DateTimeImmutable;
use Doctrine\ORM\Mapping as ORM;
use Doctrine\DBAL\Types\Types;

trait DiscountTrait
{
    #[ORM\Column(nullable: true)]
    protected ?int $discount = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE, nullable: true)]
    protected ?DateTimeImmutable $discountUntil = null;

    public function getDiscount(): ?int
    {
        return $this->discount;
    }

    public function setDiscount(?int $discount): static
    {
        $this->discount = $discount;

        return $this;
    }

    public function getDiscountUntil(): ?DateTimeImmutable
    {
        return $this->discountUntil;
    }

    public function setDiscountUntil(?DateTimeImmutable $discountUntil): static
    {
        $this->discountUntil = $discountUntil;

        return $this;
    }

    public function isDiscountActive(?DateTimeImmutable $now = null): bool
    {
        if ($this->discount === null || $this->discount <= 0) {
            return false;
        }

        if ($this->discountUntil === null) {
            return true;
        }

        return $this->discountUntil >= ($now ?? new DateTimeImmutable);
    }
}
