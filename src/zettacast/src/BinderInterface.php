<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines module installation and binding declarations.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

/**
 * Collects bindings and other configuration from application modules.
 * @since 1.0
 */
interface BinderInterface
{
    /**
     * Installs another module into this binder.
     * @param ModuleInterface $module The module whose bindings to include.
     * @return void Adds the module's bindings to this binder.
     */
    public function install(ModuleInterface $module): void;

    /**
     * Maps a requested type to its implementation.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    public function bindTo(string $abstraction, string $implementation): void;

    /**
     * Shares one instance per binding within a component.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    public function bindSingleton(string $abstraction, string $implementation): void;

    /**
     * Maps constructor parameters to named component inputs.
     * @param class-string $class The class receiving the inputs.
     * @param array<string, string> $bindings Parameter names to input names.
     * @return void Records the input mappings.
     */
    public function bindInput(string $class, array $bindings): void;
}
