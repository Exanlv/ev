<?php

namespace App\Templating;

use League\Plates\Engine;
use Tempest\Container\Container;
use Tempest\Container\DynamicInitializer;
use Tempest\Container\Singleton;
use Tempest\Intl\Translator;
use Tempest\Reflection\ClassReflector;
use UnitEnum;

class PlatesInitializer implements DynamicInitializer
{
    public function canInitialize(ClassReflector $class, null|string|UnitEnum $tag): bool
    {
        return $class->getName() === Engine::class;
    }

    #[Singleton]
    public function initialize(ClassReflector $class, null|string|UnitEnum $tag, Container $container): object
    {
        $engine = new Engine(
            __DIR__ . '/../../views',
        );

        $engine->addData(['translator' => $container->get(Translator::class)]);

        return $engine;
    }
}
