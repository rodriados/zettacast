<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Defines how a module contributes bindings to a binder.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast;

/**
 * A module contributes configuration information, typically interface bindings,
 * which will be used to create an injector.
 * @since 1.0
 */
interface ModuleInterface
{
    /**
     * Contributes this module's bindings to the supplied binder.
     * @param BinderInterface $binder The binder that receives the bindings.
     * @return void Registers bindings directly on the binder.
     */
    public function useBinder(BinderInterface $binder): void;
}
