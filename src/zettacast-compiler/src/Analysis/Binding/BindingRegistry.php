<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Captures a snapshot of module declarations.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis\Binding;

use Zettacast\Compiler\Analysis\QualifiedName;

/**
 * Captures a snapshot of module declarations.
 * @since 1.0
 */
final readonly class BindingRegistry implements BindingRegistryInterface
{
    /**
     * Creates the BindingRegistry record.
     * @param array<string, DependencyBinding> $types Class map.
     * @param array<string, InputBinding> $inputs Input map.
     * @return void Initializes the record.
     */
    public function __construct(
        private array $types,
        private array $inputs,
    ) {}

    /**
     * Finds an explicit class mapping.
     * @param string $type Requested class or interface.
     * @return ?DependencyBinding The declaration, if present.
     */
    public function dependencyBinding(string $type): ?DependencyBinding
    {
        return $this->types[$type] ?? null;
    }

    /**
     * Finds an explicit input mapping.
     * @param string $class Concrete consumer.
     * @param string $parameter Constructor parameter.
     * @return ?InputBinding The declaration, if present.
     */
    public function inputBinding(string $class, string $parameter): ?InputBinding
    {
        return $this->inputs[QualifiedName::parameter($class, $parameter)] ?? null;
    }

    /**
     * Iterates over mappings without exposing internal lookup keys.
     * @return iterable<int, InputBinding> Mappings in declaration order.
     */
    public function inputBindings(): iterable
    {
        foreach ($this->inputs as $mapping) {
            yield $mapping;
        }
    }
}
