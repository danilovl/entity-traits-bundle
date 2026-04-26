<?php declare(strict_types=1);

namespace Danilovl\EntityTraitsBundle;

use Danilovl\EntityTraitsBundle\DependencyInjection\EntityTraitsExtension;
use Symfony\Component\DependencyInjection\Extension\ExtensionInterface;
use Symfony\Component\HttpKernel\Bundle\Bundle;

final class EntityTraitsBundle extends Bundle
{
    public function getContainerExtension(): ExtensionInterface
    {
        return new EntityTraitsExtension;
    }
}
