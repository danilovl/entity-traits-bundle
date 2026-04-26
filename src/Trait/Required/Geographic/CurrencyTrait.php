<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle\Trait\Required\Geographic;

use Doctrine\ORM\Mapping as ORM;

trait CurrencyTrait
{
    #[ORM\Column(length: 3, nullable: false, options: ['default' => 'EUR'])]
    protected string $currency = 'EUR';

    public function getCurrency(): string
    {
        return $this->currency;
    }

    public function setCurrency(string $currency): static
    {
        $this->currency = $currency;

        return $this;
    }
}
