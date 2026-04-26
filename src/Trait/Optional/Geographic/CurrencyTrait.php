<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Optional\Geographic;

use Doctrine\ORM\Mapping as ORM;

trait CurrencyTrait
{
    #[ORM\Column(length: 3, nullable: true, options: ['default' => 'EUR'])]
    protected ?string $currency = null;

    public function getCurrency(): ?string
    {
        return $this->currency;
    }

    public function setCurrency(?string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }
}
