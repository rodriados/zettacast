<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Tests module and input metadata without running modules.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use PHPUnit\Framework\TestCase;
use ReflectionClass;
use Zettacast\Attribute\Component;

/**
 * Verifies attribute defaults and side effects.
 * @since 1.0
 */
final class ComponentMetadataTest extends TestCase
{
    /**
     * Reads module names without running configuration.
     * @return void Fails if lookup runs a module or changes its inputs.
     */
    public function testReadingModulesDoesNotExecuteConfiguration(): void
    {
        $before = ApplicationModule::$configurations;
        $metadata = (new ReflectionClass(ModuleComponent::class))->getAttributes(Component::class)[0]->newInstance();

        self::assertSame([ApplicationModule::class], $metadata->modules);
        self::assertSame([], $metadata->inputs);
        self::assertSame($before, ApplicationModule::$configurations);
    }

    /**
     * Reads input names on a component without a constructor.
     * @return void Fails if input metadata needs a module or constructor.
     */
    public function testInputsNeedNeitherModulesNorAConstructor(): void
    {
        $reflection = new ReflectionClass(InputComponent::class);
        $metadata = $reflection->getAttributes(Component::class)[0]->newInstance();

        self::assertNull($reflection->getConstructor());
        self::assertSame([], $metadata->modules);
        self::assertSame(['timezone'], $metadata->inputs);
    }
}
