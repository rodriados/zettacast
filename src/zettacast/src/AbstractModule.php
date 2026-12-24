<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Manages the active binder while a module configures its bindings.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

/**
 * Declares bindings while the compiler configures this module.
 * @since 1.0
 */
abstract class AbstractModule implements ModuleInterface
{
    /**
     * The binder is available only during configure().
     * @var BinderInterface|null The module's target binder instance.
     */
    private ?BinderInterface $binder = null;

    /**
     * Contributes this module's bindings to the supplied binder.
     * @param BinderInterface $binder The binder that receives the bindings.
     * @return void Registers bindings directly on the binder.
     */
    final public function useBinder(BinderInterface $binder): void
    {
        if (!is_null($this->binder)) {
            throw ModuleException::reentryIsNotAllowed();
        }

        try {
            $this->binder = $binder;
            $this->configure();
        } finally {
            $this->binder = null;
        }
    }

    /**
     * Provides access to the binder during configuration.
     * @return BinderInterface The active binder.
     * @throws ModuleException Outside a configuration call.
     */
    private function binder(): BinderInterface
    {
        return $this->binder ?? throw ModuleException::configurationRequired();
    }

    /**
     * Maps a requested type to its implementation.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    final protected function bindTo(string $abstraction, string $implementation): void
    {
        $this->binder()->bindTo($abstraction, $implementation);
    }

    /**
     * Shares one instance per binding within a component.
     * @param class-string $abstraction The requested type.
     * @param class-string $implementation The concrete class to use.
     * @return void Records the class binding.
     */
    final protected function bindSingleton(string $abstraction, string $implementation): void
    {
        $this->binder()->bindSingleton($abstraction, $implementation);
    }

    /**
     * Maps constructor parameters to named component inputs.
     * @param class-string $class The class receiving the inputs.
     * @param array<string, string> $bindings Parameter names to input names.
     * @return void Records the input mappings.
     */
    final protected function bindInput(string $class, array $bindings): void
    {
        $this->binder()->bindInput($class, $bindings);
    }

    /**
     * Declares the bindings for this module.
     * @return void Applies the declarations to the active binder.
     */
    abstract protected function configure(): void;
}
