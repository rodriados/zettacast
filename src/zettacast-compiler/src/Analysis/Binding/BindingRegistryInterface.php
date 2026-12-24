<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Provides read-only access to collected bindings.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

/**
 * Provides read-only access to collected bindings.
 * @since 1.0
 */
interface BindingRegistryInterface
{
    /**
     * Finds an explicit class mapping.
     * @param string $type Requested class or interface.
     * @return ?DependencyBinding The declaration, if present.
     */
    public function dependencyBinding(string $type): ?DependencyBinding;

    /**
     * Finds an explicit input mapping.
     * @param string $class Concrete consumer.
     * @param string $parameter Constructor parameter.
     * @return ?InputBinding The declaration, if present.
     */
    public function inputBinding(string $class, string $parameter): ?InputBinding;

    /**
     * Iterates over mappings for validation before traversal.
     * @return iterable<int, InputBinding> Mappings in declaration order.
     */
    public function inputBindings(): iterable;
}
