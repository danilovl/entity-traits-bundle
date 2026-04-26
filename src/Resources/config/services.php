<?php declare(strict_types=1);

use Danilovl\EntityTraitsBundle\EventListener\{
    AutoIdentifierListener,
    BlameableListener,
    LastLoginAtListener,
    RequestContextListener,
    RevisionListener,
    SluggableListener,
    SoftDeletableListener,
    TagsNormalizationListener,
    TimestampableListener,
    TreePathListener
};
use Symfony\Component\DependencyInjection\Loader\Configurator\ContainerConfigurator;

return static function (ContainerConfigurator $configurator): void {
    $services = $configurator->services()
        ->defaults()
        ->autowire()
        ->autoconfigure();

    $autoloadDirs = [
        'Danilovl\\EntityTraitsBundle\\EventListener\\' => '../../EventListener/',
        'Danilovl\\EntityTraitsBundle\\Validator\\' => '../../Validator/',
        'Danilovl\\EntityTraitsBundle\\Doctrine\\Filter\\' => '../../Doctrine/Filter/',
    ];

    foreach ($autoloadDirs as $namespace => $path) {
        $services->load($namespace, $path);
    }

    $services->set(TimestampableListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);

    $services->set(BlameableListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);

    $services->set(SluggableListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);

    $services->set(SoftDeletableListener::class)
        ->tag('doctrine.event_listener', ['event' => 'onFlush']);

    $services->set(RequestContextListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist']);

    $services->set(LastLoginAtListener::class)
        ->tag('kernel.event_listener', [
            'event' => 'Symfony\Component\Security\Http\Event\LoginSuccessEvent',
            'method' => 'onLoginSuccess',
        ]);

    $services->set(RevisionListener::class)
        ->tag('doctrine.event_listener', ['event' => 'onFlush']);

    $services->set(TreePathListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preUpdate'])
        ->tag('doctrine.event_listener', ['event' => 'postPersist']);

    $services->set(TagsNormalizationListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist'])
        ->tag('doctrine.event_listener', ['event' => 'preUpdate']);

    $services->set(AutoIdentifierListener::class)
        ->tag('doctrine.event_listener', ['event' => 'prePersist']);
};
