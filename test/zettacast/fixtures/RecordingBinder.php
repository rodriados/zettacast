<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Records binding declarations in configuration order.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Test;

use Zettacast\BinderInterface;
use Zettacast\ModuleInterface;

/**
 * Collects declarations without resolving a dependency graph.
 * @since 1.0
 */
final class RecordingBinder implements BinderInterface
{
    /** @var list<array{class-string, class-string}> */
    public array $classes = [];

    /** @var list<array{class-string, class-string}> */
    public array $singletons = [];

    /** @var list<array{class-string, array<string, string>}> */
    public array $inputs = [];

    /**
     * Collects a module’s binding declarations.
     * @param ModuleInterface $module The module to configure.
     * @return void Runs configuration with this binder.
     */
    public function install(ModuleInterface $module): void
    {
        $module->useBinder($this);
    }

    /**
     * Maps a requested type to its implementation.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    public function bindTo(string $abstraction, string $implementation): void
    {
        $this->classes[] = [$abstraction, $implementation];
    }

    /**
     * Shares one instance per binding within a component.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    public function bindSingleton(string $abstraction, string $implementation): void
    {
        $this->singletons[] = [$abstraction, $implementation];
    }

    /**
     * Maps constructor parameters to named component inputs.
     * @param class-string $class The class receiving the inputs.
     * @param array<string, string> $bindings Parameter names to input names.
     * @return void Records the input mappings.
     */
    public function bindInput(string $class, array $bindings): void
    {
        $this->inputs[] = [$class, $bindings];
    }
}
