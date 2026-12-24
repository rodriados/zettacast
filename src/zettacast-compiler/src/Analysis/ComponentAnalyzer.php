<?php
/**
 * Zettacast: a simple, fast and lightweight PHP dependency injection.
 * @file Analyzes component methods without generating PHP.
 * @author Rodrigo Siqueira <rodriados@gmail.com>
 * @copyright 2015-present Rodrigo Siqueira
 * @license MIT License
 */
declare(strict_types=1);

namespace Zettacast\Compiler\Analysis;

use ReflectionClass;
use ReflectionMethod;
use Throwable;
use Zettacast\AbstractComponent;
use Zettacast\Attribute\Component;
use Zettacast\Compiler\Analysis\Binding\BindingCollector;
use Zettacast\Compiler\Analysis\Binding\BindingRegistry;
use Zettacast\Compiler\Analysis\Graph\ComponentGraph;
use Zettacast\Compiler\Analysis\Graph\EntryPoint;
use Zettacast\Compiler\Analysis\Resolution\DependencyResolver;
use Zettacast\Compiler\Analysis\Resolution\InputResolver;
use Zettacast\Compiler\Exception\BindingException;
use Zettacast\Compiler\Exception\EntryPointException;
use Zettacast\ModuleException;
use Zettacast\ModuleInterface;

/**
 * Coordinates an isolated analysis for each component.
 * @since 1.0
 */
final class ComponentAnalyzer
{
    /**
     * Builds a graph only after every entry point succeeds.
     * @param class-string $component Abstract component class.
     * @return ComponentGraph Validated methods and component inputs.
     */
    public function analyze(string $component): ComponentGraph
    {
        if (!is_subclass_of($component, AbstractComponent::class)) {
            throw EntryPointException::invalidEntryPoint($component, []);
        }

        $class = new ReflectionClass($component);
        $metadata = $this->metadata($class);
        $registry = $this->collectBindings($metadata);
        $inputs = new InputResolver($metadata->inputs, $registry);
        $resolver = new DependencyResolver($registry, $inputs);

        // Visit every method before checking for unused component inputs.
        $entries = iterator_to_array($this->entryPoints($class, $resolver));
        $resolvedInputs = iterator_to_array($inputs->finish($component));

        return new ComponentGraph($component, $resolvedInputs, $entries);
    }

    /**
     * Reads the attribute from an abstract application component.
     * @param ReflectionClass<AbstractComponent> $class Candidate.
     * @return Component The component's module and input declarations.
     */
    private function metadata(ReflectionClass $class): Component
    {
        $attributes = $class->getAttributes(Component::class);

        if (!$class->isAbstract() || count($attributes) !== 1) {
            throw EntryPointException::expectedAbstractComponent($class->name);
        }

        try {
            return $attributes[0]->newInstance();
        } catch (Throwable $failure) {
            throw EntryPointException::invalidComponentMetadata($class->name, $failure);
        }
    }

    /**
     * Collects all declarations before resolving any method.
     * @param Component $metadata Component configuration.
     * @return BindingRegistry The bindings for this analysis.
     */
    private function collectBindings(Component $metadata): BindingRegistry
    {
        $collector = new BindingCollector();

        foreach ($metadata->modules as $module) {
            $collector->install($this->module($module));
        }

        return $collector->registry();
    }

    /**
     * Analyzes each abstract factory method in declaration order.
     * @param ReflectionClass<AbstractComponent> $class Component class.
     * @param DependencyResolver $resolver Resolver for this component.
     * @return iterable<string, EntryPoint> Plans keyed by method name.
     */
    private function entryPoints(ReflectionClass $class, DependencyResolver $resolver): iterable
    {
        foreach ($class->getMethods(ReflectionMethod::IS_ABSTRACT) as $method) {
            yield $method->name => new EntryPoint($method, $resolver->resolve($method));
        }
    }

    /**
     * Checks the attribute value before running a module constructor.
     * @param string $module Declared module class.
     * @return ModuleInterface A fresh module ready for installation.
     */
    private function module(string $module): ModuleInterface
    {
        try {
            return !is_subclass_of($module, ModuleInterface::class)
                ? throw ModuleException::expectedModule()
                : new $module();
        } catch (Throwable $failure) {
            throw BindingException::invalidModule($module, $failure);
        }
    }
}
