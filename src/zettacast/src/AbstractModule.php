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
 * A helper class used to add bindings to an injector.
 * @since 1.0
 */
abstract class AbstractModule implements ModuleInterface
{
    /**
     * The binder instance to which this module must configure.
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
     * Declares the bindings for this module.
     * @return void Applies the declarations to the active binder.
     */
    abstract protected function configure(): void;
}
